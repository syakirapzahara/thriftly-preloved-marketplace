<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ThriftlyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_localization_switch_and_public_catalog(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Thriftly')
            ->assertSee('Temukan Barang Preloved');

        $this->get('/language/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Discover Quality Curated Preloved Items');

        $this->get('/language/invalid')->assertStatus(400);
    }

    public function test_role_middleware_protects_admin_and_member_areas(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@thriftly.test')->firstOrFail();
        $member = User::where('email', 'budi@thriftly.test')->firstOrFail();

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');

        // Member cannot access admin area, can access both sell & buy areas
        $this->actingAs($member)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($member)->get('/dashboard')->assertOk();
        $this->actingAs($member)->get('/sell/products')->assertOk();
        $this->actingAs($member)->get('/buy/orders')->assertOk();

        // Admin cannot access member area, can access admin area
        $this->actingAs($admin)->get('/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_member_cannot_buy_or_offer_own_product(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $ownProduct = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($nadia)
            ->post("/buy/products/{$ownProduct->id}/offers", [
                'offered_price' => 100000,
            ])
            ->assertSessionHas('error');

        $this->actingAs($nadia)
            ->get("/buy/checkout/{$ownProduct->id}")
            ->assertRedirect("/products/{$ownProduct->id}")
            ->assertSessionHas('error');
    }

    public function test_full_dual_role_crud_and_escrow_order_lifecycle(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('email', 'admin@thriftly.test')->firstOrFail();
        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();

        // 1. Admin CRUD Category
        $this->actingAs($admin)->post('/admin/categories', [
            'name_id' => 'Aksesoris Vintage',
            'name_en' => 'Vintage Accessories',
            'description' => 'Jam tangan dan kacamata preloved.',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('name_id', 'Aksesoris Vintage')->firstOrFail();

        $this->actingAs($admin)->put("/admin/categories/{$category->id}", [
            'name_id' => 'Aksesoris Retro',
            'name_en' => 'Retro Accessories',
            'description' => 'Updated desc',
        ])->assertRedirect('/admin/categories');

        // 2. Member (Nadia) CRUD Product + Admin Curation
        $this->actingAs($nadia)->post('/sell/products', [
            'category_id' => $category->id,
            'title' => 'Jam Tangan Casio Vintage',
            'brand' => 'Casio',
            'size' => 'All Size',
            'condition_grade' => 'A',
            'defect_notes' => 'Gores halus di clasp.',
            'description' => 'Masih nyala normal, baterai baru.',
            'price' => 250000,
        ])->assertRedirect('/sell/products');

        $product = Product::where('title', 'Jam Tangan Casio Vintage')->firstOrFail();
        $this->assertEquals('pending', $product->status);

        $this->actingAs($admin)->post("/admin/curation/{$product->id}/approve", [
            'curation_note' => 'Terverifikasi bagus',
        ])->assertRedirect();

        $product->refresh();
        $this->assertEquals('approved', $product->status);

        // 3. Member (Budi) CRUD Address
        $this->actingAs($budi)->post('/buy/addresses', [
            'recipient_name' => 'Budi Utama',
            'phone' => '081234567890',
            'address_line' => 'Jl. Sudirman No. 88',
            'city' => 'Jakarta',
            'postal_code' => '10220',
            'is_default' => 1,
        ])->assertRedirect('/buy/addresses');

        $address = Address::where('recipient_name', 'Budi Utama')->firstOrFail();

        // 4. Member (Budi) CRUD Offer + Member (Nadia) Accepts
        $this->actingAs($budi)->post("/buy/products/{$product->id}/offers", [
            'offered_price' => 200000,
            'message' => 'Boleh 200rb?',
        ])->assertRedirect('/buy/offers');

        $offer = Offer::where('product_id', $product->id)->where('buyer_id', $budi->id)->firstOrFail();

        $this->actingAs($budi)->put("/buy/offers/{$offer->id}", [
            'offered_price' => 210000,
            'message' => 'Naik jadi 210rb deh kak',
        ])->assertRedirect('/buy/offers');

        $this->actingAs($nadia)->post("/sell/offers/{$offer->id}/accept")->assertRedirect();
        $offer->refresh();
        $this->assertEquals('accepted', $offer->status);

        // 5. Transaction: Checkout with Accepted Offer -> Escrow -> Delivery -> Completed
        $this->actingAs($budi)->post("/buy/checkout/{$product->id}", [
            'address_id' => $address->id,
            'offer_id' => $offer->id,
        ])->assertRedirect();

        $order = Order::where('product_id', $product->id)->firstOrFail();
        $this->assertEquals(210000, $order->final_price);
        $this->assertEquals('pending_payment', $order->status);
        $this->assertEquals('reserved', $product->fresh()->status);

        $this->actingAs($budi)->post("/buy/orders/{$order->id}/payment", [
            'payment_proof' => UploadedFile::fake()->create('proof.jpg', 100, 'image/jpeg'),
        ])->assertRedirect();
        $this->assertEquals('waiting_verification', $order->fresh()->status);

        $this->actingAs($admin)->post("/admin/payments/{$order->id}/verify")->assertRedirect();
        $this->assertEquals('paid', $order->fresh()->status);

        $this->actingAs($nadia)->post("/sell/orders/{$order->id}/tracking", [
            'tracking_number' => 'JNE123456789',
        ])->assertRedirect();
        $this->assertEquals('shipped', $order->fresh()->status);

        $this->actingAs($budi)->post("/buy/orders/{$order->id}/confirm")->assertRedirect();
        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertEquals('sold', $product->fresh()->status);

        // 6. Member (Budi) CRUD Review
        $this->actingAs($budi)->post("/buy/orders/{$order->id}/review", [
            'rating' => 5,
            'comment' => 'Barang sesuai deskripsi, mantap!',
        ])->assertRedirect('/buy/reviews');

        $review = Review::where('order_id', $order->id)->firstOrFail();

        $this->actingAs($budi)->put("/buy/reviews/{$review->id}", [
            'rating' => 5,
            'comment' => 'Pengiriman cepat dan aman!',
        ])->assertRedirect('/buy/reviews');

        $this->assertEquals('Pengiriman cepat dan aman!', $review->fresh()->comment);
    }
}
