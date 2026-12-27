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
            ->assertSee('Preloved Pilihan, Kondisi Transparan.');

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Temukan Barang Preloved');

        $this->get('/language/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Curated Preloved, Transparent Condition.');

        $this->get('/catalog')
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

        $this->actingAs($member)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($member)->get('/dashboard')->assertOk();
        $this->actingAs($member)->get('/sell/products')->assertOk();
        $this->actingAs($member)->get('/buy/orders')->assertOk();

        $this->actingAs($admin)->get('/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
    }

    public function test_member_cannot_buy_or_offer_own_product(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $ownProduct = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($nadia)
            ->post("/buy/products/{$ownProduct->id}/offers", [
                'offered_price' => 250000,
            ])
            ->assertSessionHas('error');

        $this->actingAs($nadia)
            ->get("/buy/checkout/{$ownProduct->id}")
            ->assertRedirect("/products/{$ownProduct->id}")
            ->assertSessionHas('error');
    }

    public function test_grade_c_requires_defect_notes_and_edit_triggers_recuration(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($nadia)
            ->post('/sell/products', [
                'category_id' => $category->id,
                'title' => 'Tas Bekas Grade C',
                'brand' => 'Herschel',
                'size' => 'M',
                'condition_grade' => 'C',
                'defect_notes' => '',
                'description' => 'Tas bekas harian.',
                'price' => 120000,
            ])
            ->assertSessionHasErrors('defect_notes');

        $approved = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($nadia)
            ->put("/sell/products/{$approved->id}", [
                'category_id' => $approved->category_id,
                'title' => $approved->title . ' (Updated)',
                'brand' => $approved->brand,
                'size' => $approved->size,
                'condition_grade' => $approved->condition_grade,
                'defect_notes' => $approved->defect_notes,
                'description' => $approved->description,
                'price' => $approved->price,
            ])
            ->assertRedirect('/sell/products');

        $this->assertEquals('pending', $approved->fresh()->status);
    }

    public function test_anti_lowball_offer_and_seller_can_revoke_accepted_deal(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();
        $product = Product::where('seller_id', $nadia->id)
            ->where('status', 'approved')
            ->whereDoesntHave('offers', fn ($q) => $q->where('buyer_id', $budi->id))
            ->firstOrFail();

        $lowball = (int) floor($product->price * 0.4);
        $this->actingAs($budi)
            ->post("/buy/products/{$product->id}/offers", [
                'offered_price' => $lowball,
            ])
            ->assertSessionHasErrors('offered_price');

        $validOfferPrice = (int) round($product->price * 0.8);
        $this->actingAs($budi)
            ->post("/buy/products/{$product->id}/offers", [
                'offered_price' => $validOfferPrice,
            ])
            ->assertRedirect('/buy/offers');

        $offer = Offer::where('product_id', $product->id)->where('buyer_id', $budi->id)->firstOrFail();

        $this->actingAs($nadia)->post("/sell/offers/{$offer->id}/accept")->assertRedirect();
        $this->assertEquals('accepted', $offer->fresh()->status);

        $this->actingAs($nadia)->post("/sell/offers/{$offer->id}/revoke")->assertRedirect();
        $this->assertEquals('cancelled', $offer->fresh()->status);
    }

    public function test_username_registration_and_in_app_chat_workflow(): void
    {
        $this->seed();

        // Username with spaces must fail alpha_dash validation
        $this->post('/register', [
            'name' => 'nama pakai spasi',
            'email' => 'newuser@thriftly.test',
            'phone' => '081299999999',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('name');

        // Valid Shopee-style username succeeds
        $this->post('/register', [
            'name' => 'Syakira_Thrift',
            'email' => 'syakira@thriftly.test',
            'phone' => '081299999999',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/dashboard');

        $newUser = User::where('email', 'syakira@thriftly.test')->firstOrFail();
        $this->assertEquals('syakira_thrift', $newUser->name);

        // In-App Chat: ask seller about product, unread count increments, seller reads & replies
        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $product = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($newUser)
            ->post("/messages/{$product->id}/{$nadia->id}", [
                'body' => 'Kak, apakah jaketnya masih tersedia?',
            ])
            ->assertRedirect("/messages/{$product->id}/{$nadia->id}");

        $this->assertGreaterThanOrEqual(1, $nadia->unreadMessagesCount());

        // Seller opens chat -> marks messages read & sees message
        $this->actingAs($nadia)
            ->get("/messages/{$product->id}/{$newUser->id}")
            ->assertOk()
            ->assertSee('Kak, apakah jaketnya masih tersedia?');

        // Cannot chat with self
        $this->actingAs($nadia)
            ->get("/messages/{$product->id}/{$nadia->id}")
            ->assertForbidden();

        // Profile update (bio & phone)
        $this->actingAs($newUser)
            ->put('/profile', [
                'phone' => '081288887777',
                'bio' => 'Koleksi preloved terawat',
            ])
            ->assertRedirect('/dashboard');

        $this->assertEquals('Koleksi preloved terawat', $newUser->fresh()->bio);
    }

    public function test_full_dual_role_crud_and_direct_deal_order_lifecycle(): void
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

        // 2. Member (Nadia) CRUD Product with Multiple Photos + Admin Curation
        $this->actingAs($nadia)->post('/sell/products', [
            'category_id' => $category->id,
            'title' => 'Jam Tangan Casio Vintage',
            'brand' => 'Casio',
            'size' => 'All Size',
            'condition_grade' => 'A',
            'defect_notes' => 'Gores halus di clasp.',
            'description' => 'Masih nyala normal, baterai baru.',
            'price' => 250000,
            'images' => [
                UploadedFile::fake()->create('front.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('back.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('clasp.jpg', 100, 'image/jpeg'),
            ],
        ])->assertRedirect('/sell/products');

        $product = Product::where('title', 'Jam Tangan Casio Vintage')->firstOrFail();
        $this->assertEquals('pending', $product->status);
        $this->assertCount(3, $product->images);
        $this->assertCount(3, $product->allImageUrls());

        // Quick approve without sending curation_note must succeed
        $this->actingAs($admin)->post("/admin/curation/{$product->id}/approve")->assertRedirect();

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
        $this->assertEquals('accepted', $offer->fresh()->status);

        // 5. Transaction: Direct Deal Checkout (COD) auto-applies accepted offer!
        $this->actingAs($budi)->post("/buy/checkout/{$product->id}", [
            'address_id' => $address->id,
            'handover_method' => 'cod',
            'buyer_note' => 'COD depan kampus jam 4 sore',
        ])->assertRedirect();

        $order = Order::where('product_id', $product->id)->firstOrFail();
        $this->assertEquals(210000, $order->final_price);
        $this->assertEquals('cod', $order->handover_method);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('reserved', $product->fresh()->status);

        // Admin cannot curate reserved product, can monitor orders read-only
        $this->actingAs($admin)->post("/admin/curation/{$product->id}/reject", [
            'curation_note' => 'Should not override reserved',
        ])->assertSessionHas('error');
        $this->assertEquals('reserved', $product->fresh()->status);

        $this->actingAs($admin)->get('/admin/orders')
            ->assertOk()
            ->assertSee($order->order_code);

        // Seller confirms & adds coordination note -> in_progress
        $this->actingAs($nadia)->post("/sell/orders/{$order->id}/confirm", [
            'seller_note' => 'Oke siap ketemu di gerbang utama jam 16.00',
        ])->assertRedirect();
        $this->assertEquals('in_progress', $order->fresh()->status);

        // Buyer confirms received -> completed & product sold
        $this->actingAs($budi)->post("/buy/orders/{$order->id}/confirm")->assertRedirect();
        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertEquals('sold', $product->fresh()->status);

        // 6. Member (Budi) CRUD Review
        $this->actingAs($budi)->post("/buy/orders/{$order->id}/review", [
            'rating' => 5,
            'comment' => 'Barang sesuai deskripsi, COD lancar!',
        ])->assertRedirect('/buy/reviews');

        $review = Review::where('order_id', $order->id)->firstOrFail();

        $this->actingAs($budi)->put("/buy/reviews/{$review->id}", [
            'rating' => 5,
            'comment' => 'Penjual ramah dan terpercaya!',
        ])->assertRedirect('/buy/reviews');

        $this->assertEquals('Penjual ramah dan terpercaya!', $review->fresh()->comment);
    }

    public function test_chat_blocks_unapproved_and_rejected_products(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();
        $pendingProduct = Product::where('seller_id', $nadia->id)->where('status', 'pending')->firstOrFail();

        $this->actingAs($budi)
            ->get("/messages/{$pendingProduct->id}/{$nadia->id}")
            ->assertForbidden();

        $this->actingAs($budi)
            ->post("/messages/{$pendingProduct->id}/{$nadia->id}", [
                'body' => 'Trying to chat on pending product',
            ])
            ->assertForbidden();
    }

    public function test_price_change_invalidates_active_offers_and_revoked_offer_checkout_fails_cleanly(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();
        $address = $budi->addresses()->firstOrFail();

        $product = Product::where('seller_id', $nadia->id)
            ->where('status', 'approved')
            ->whereDoesntHave('offers', fn ($q) => $q->where('buyer_id', $budi->id))
            ->firstOrFail();

        $offerPrice = (int) round($product->price * 0.8);
        $this->actingAs($budi)->post("/buy/products/{$product->id}/offers", [
            'offered_price' => $offerPrice,
        ])->assertRedirect('/buy/offers');

        $offer = Offer::where('product_id', $product->id)->where('buyer_id', $budi->id)->firstOrFail();
        $this->actingAs($nadia)->post("/sell/offers/{$offer->id}/accept")->assertRedirect();
        $this->assertEquals('accepted', $offer->fresh()->status);

        // Seller changes ONLY price -> stays approved, but active offer MUST be rejected
        $this->actingAs($nadia)->put("/sell/products/{$product->id}", [
            'category_id' => $product->category_id,
            'title' => $product->title,
            'brand' => $product->brand,
            'size' => $product->size,
            'condition_grade' => $product->condition_grade,
            'defect_notes' => $product->defect_notes,
            'description' => $product->description,
            'price' => $product->price - 50000,
        ])->assertRedirect('/sell/products');

        $this->assertEquals('approved', $product->fresh()->status);
        $this->assertEquals('rejected', $offer->fresh()->status);

        // Attempting checkout with the invalidated offer_id redirects cleanly with error
        $this->actingAs($budi)->post("/buy/checkout/{$product->id}", [
            'address_id' => $address->id,
            'offer_id' => $offer->id,
            'handover_method' => 'cod',
        ])->assertRedirect("/products/{$product->id}")
            ->assertSessionHas('error');
    }

    public function test_order_address_snapshot_is_immutable_and_seller_detail_and_cancel_audit_work(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();
        $address = $budi->addresses()->firstOrFail();
        $originalLine = $address->address_line;

        $product = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($budi)->post("/buy/checkout/{$product->id}", [
            'address_id' => $address->id,
            'handover_method' => 'cod',
            'buyer_note' => 'COD sore',
        ])->assertRedirect();

        $order = Order::where('product_id', $product->id)->firstOrFail();

        // Buyer edits saved address later -> historical order snapshot MUST stay unchanged
        $this->actingAs($budi)->put("/buy/addresses/{$address->id}", [
            'recipient_name' => $address->recipient_name,
            'phone' => $address->phone,
            'address_line' => 'Jl. Baru Pindah No. 999',
            'city' => 'Surabaya',
            'postal_code' => '60111',
            'is_default' => 0, // Unchecking default on only address must keep it default!
        ])->assertRedirect('/buy/addresses');

        $this->assertTrue((bool) $address->fresh()->is_default);
        $this->assertEquals($originalLine, $order->fresh()->shippingSnapshot()['address_line']);

        // Seller can view dedicated seller order detail page
        $this->actingAs($nadia)
            ->get("/sell/orders/{$order->id}")
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee($originalLine);

        // Seller cancels with reason -> audit columns recorded & product restored to approved
        $this->actingAs($nadia)->post("/sell/orders/{$order->id}/cancel", [
            'cancel_reason' => 'Jadwal COD bentrok',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals($nadia->id, $order->cancelled_by);
        $this->assertEquals('Jadwal COD bentrok', $order->cancel_reason);
        $this->assertEquals('approved', $product->fresh()->status);
    }

    public function test_security_role_guard_case_insensitive_username_max_images_and_slug_stability(): void
    {
        Storage::fake('public');
        $this->seed();

        // 1. User mass-assignment cannot set role
        $massUser = new User([
            'name' => 'test_guard',
            'email' => 'guard@thriftly.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $this->assertNull($massUser->role);

        // 2. Case-insensitive duplicate username fails validation cleanly (no 500 error)
        $this->post('/register', [
            'name' => 'NADIA_THRIFT',
            'email' => 'dup@thriftly.test',
            'phone' => '081200009999',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('name');

        // 3. Category update preserves existing slug
        $admin = User::where('email', 'admin@thriftly.test')->firstOrFail();
        $category = Category::where('slug', 'jaket-outerwear')->firstOrFail();
        $this->actingAs($admin)->put("/admin/categories/{$category->id}", [
            'name_id' => 'Jaket & Mantel',
            'name_en' => 'Jackets & Coats',
            'description' => 'Updated',
        ])->assertRedirect('/admin/categories');
        $this->assertEquals('jaket-outerwear', $category->fresh()->slug);

        // 4. Exceeding 5 photos total on product update returns validation error instead of silent drop
        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $product = Product::where('seller_id', $nadia->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($nadia)->put("/sell/products/{$product->id}", [
            'category_id' => $product->category_id,
            'title' => $product->title,
            'brand' => $product->brand,
            'size' => $product->size,
            'condition_grade' => $product->condition_grade,
            'defect_notes' => $product->defect_notes,
            'description' => $product->description,
            'price' => $product->price,
            'images' => [
                UploadedFile::fake()->create('p1.jpg', 50, 'image/jpeg'),
                UploadedFile::fake()->create('p2.jpg', 50, 'image/jpeg'),
                UploadedFile::fake()->create('p3.jpg', 50, 'image/jpeg'),
                UploadedFile::fake()->create('p4.jpg', 50, 'image/jpeg'),
                UploadedFile::fake()->create('p5.jpg', 50, 'image/jpeg'),
            ],
        ])->assertSessionHasErrors('images');
    }

    public function test_public_member_profile_nullable_size_formatted_rupiah_and_split_pane_messages(): void
    {
        $this->seed();

        $nadia = User::where('email', 'nadia@thriftly.test')->firstOrFail();
        $budi = User::where('email', 'budi@thriftly.test')->firstOrFail();
        $electronics = Category::where('slug', 'elektronik')->firstOrFail();

        // 1. Public profile accessible by guest & shows seller listings; admin profile returns 404
        $this->get('/u/nadia_thrift')
            ->assertOk()
            ->assertSee('@nadia_thrift')
            ->assertSee('Jaket Denim Vintage');

        $this->get('/u/admin_thriftly')->assertNotFound();

        // 2. Electronics product without size/brand and with formatted Rupiah price ("1.250.000") succeeds
        $this->actingAs($nadia)->post('/sell/products', [
            'category_id' => $electronics->id,
            'title' => 'Headphone Sony WH-1000XM4',
            'brand' => '',
            'size' => '',
            'condition_grade' => 'A',
            'description' => 'Suara jernih, ANC normal, lengkap case.',
            'price' => '1.250.000',
        ])->assertRedirect('/sell/products');

        $electronicItem = Product::where('title', 'Headphone Sony WH-1000XM4')->firstOrFail();
        $this->assertNull($electronicItem->size);
        $this->assertNull($electronicItem->brand);
        $this->assertEquals(1250000, $electronicItem->price);

        // 3. Split-pane /messages renders both conversation list and active thread preview
        $this->actingAs($budi)->get('/messages')
            ->assertOk()
            ->assertSee('@nadia_thrift')
            ->assertSee('Lebar dada sekitar 55 cm');
    }
}
