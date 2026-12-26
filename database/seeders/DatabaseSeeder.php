<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@thriftly.test'],
            [
                'name' => 'admin_thriftly',
                'password' => Hash::make('password'),
                'phone' => '081200000001',
            ]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $nadia = User::updateOrCreate(
            ['email' => 'nadia@thriftly.test'],
            [
                'name' => 'nadia_thrift',
                'password' => Hash::make('password'),
                'phone' => '081200000002',
            ]
        );
        $nadia->forceFill(['role' => 'member'])->save();

        $budi = User::updateOrCreate(
            ['email' => 'budi@thriftly.test'],
            [
                'name' => 'budi_s',
                'password' => Hash::make('password'),
                'phone' => '081200000003',
            ]
        );
        $budi->forceFill(['role' => 'member'])->save();

        $categoriesData = [
            ['name_id' => 'Jaket & Outerwear', 'name_en' => 'Jackets & Outerwear', 'slug' => 'jaket-outerwear', 'description' => 'Jaket denim, hoodie, parka, dan blazer preloved.'],
            ['name_id' => 'Sepatu & Sneakers', 'name_en' => 'Shoes & Sneakers', 'slug' => 'sepatu-sneakers', 'description' => 'Sneakers original, boots, dan loafers bekas terawat.'],
            ['name_id' => 'Tas & Ransel', 'name_en' => 'Bags & Backpacks', 'slug' => 'tas-ransel', 'description' => 'Tote bag, sling bag, dan ransel harian.'],
            ['name_id' => 'Atasan & Kemeja', 'name_en' => 'Tops & Shirts', 'slug' => 'atasan-kemeja', 'description' => 'Kemeja flanel, kaos vintage, dan knitwear.'],
            ['name_id' => 'Buku & Hobi', 'name_en' => 'Books & Hobbies', 'slug' => 'buku-hobi', 'description' => 'Novel, buku desain, dan perlengkapan hobi preloved.'],
            ['name_id' => 'Elektronik', 'name_en' => 'Electronics', 'slug' => 'elektronik', 'description' => 'Kamera, headphone, gadget, dan perangkat elektronik preloved terawat.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $productsData = [
            [
                'seller_id' => $nadia->id,
                'category_id' => $categories['jaket-outerwear']->id,
                'title' => 'Jaket Denim Vintage Levi\'s Trucker',
                'brand' => 'Levi\'s',
                'size' => 'L',
                'condition_grade' => 'A',
                'defect_notes' => null,
                'description' => 'Jaket denim klasik warna medium wash. Baru dipakai 3 kali, kancing dan jahitan mulus seperti baru.',
                'price' => 385000,
                'image' => 'https://images.unsplash.com/photo-1579531936377-b29525a21d63?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'curation_note' => 'Lolos kurasi, kondisi sangat mulus.',
            ],
            [
                'seller_id' => $nadia->id,
                'category_id' => $categories['sepatu-sneakers']->id,
                'title' => 'New Balance 574 Grey Classic',
                'brand' => 'New Balance',
                'size' => '42',
                'condition_grade' => 'B',
                'defect_notes' => 'Sedikit bekas pemakaian wajar di bagian outsole, suede masih bersih.',
                'description' => 'Sneakers harian nyaman lengkap dengan tali original. Sudah dicuci bersih sebelum disimpan.',
                'price' => 520000,
                'image' => 'https://images.unsplash.com/photo-1621315271772-28b1f3a5df87?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'curation_note' => 'Grade B terverifikasi, bersih dan siap pakai.',
            ],
            [
                'seller_id' => $nadia->id,
                'category_id' => $categories['tas-ransel']->id,
                'title' => 'Ransel Kanvas Fjallraven Kanken Classic',
                'brand' => 'Fjallraven',
                'size' => '16L',
                'condition_grade' => 'B',
                'defect_notes' => 'Sedikit pudar natural di lipatan sudut bawah.',
                'description' => 'Warna forest green, resleting YKK lancar, seat pad masih ada di dalam.',
                'price' => 450000,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'curation_note' => 'Original dan fungsional.',
            ],
            [
                'seller_id' => $budi->id,
                'category_id' => $categories['atasan-kemeja']->id,
                'title' => 'Kemeja Flanel Uniqlo Kotak Navy',
                'brand' => 'Uniqlo',
                'size' => 'M',
                'condition_grade' => 'A',
                'defect_notes' => null,
                'description' => 'Bahan katun lembut dan hangat, warna masih pekat, tidak berbulu.',
                'price' => 145000,
                'image' => 'https://images.unsplash.com/photo-1568982701039-8216e9bec0d0?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'curation_note' => 'Kondisi sangat baik.',
            ],
            [
                'seller_id' => $budi->id,
                'category_id' => $categories['buku-hobi']->id,
                'title' => 'Buku Atomic Habits (Original English)',
                'brand' => 'Penguin Random House',
                'size' => 'Paperback',
                'condition_grade' => 'C',
                'defect_notes' => 'Ada beberapa garis stabilo rapi di bab 1-3 dan sedikit lipatan cover.',
                'description' => 'Buku original bahasa Inggris, halaman lengkap tidak ada yang robek.',
                'price' => 85000,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=800&q=80',
                'status' => 'approved',
                'curation_note' => 'Layak baca, minus sudah dicatat jelas.',
            ],
            [
                'seller_id' => $nadia->id,
                'category_id' => $categories['jaket-outerwear']->id,
                'title' => 'Hoodie Carhartt Heavyweight Charcoal',
                'brand' => 'Carhartt',
                'size' => 'XL',
                'condition_grade' => 'B',
                'defect_notes' => 'Tali hoodie sudah diganti dengan tali hitam polos.',
                'description' => 'Hoodie tebal cocok untuk cuaca dingin atau riding malam.',
                'price' => 310000,
                'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=800&q=80',
                'status' => 'pending',
                'curation_note' => null,
            ],
        ];

        $firstProduct = null;
        foreach ($productsData as $item) {
            $product = Product::updateOrCreate(
                ['title' => $item['title'], 'seller_id' => $item['seller_id']],
                $item
            );
            if (! $firstProduct) {
                $firstProduct = $product;
            }
        }

        Address::firstOrCreate(
            ['user_id' => $budi->id, 'recipient_name' => 'budi_s'],
            [
                'phone' => '081200000003',
                'address_line' => 'Jl. Merdeka No. 12, Kos Melati Kamar 4',
                'city' => 'Bandung',
                'postal_code' => '40115',
                'is_default' => true,
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $nadia->id, 'recipient_name' => 'nadia_thrift'],
            [
                'phone' => '081200000002',
                'address_line' => 'Jl. Kemang Raya No. 25, Jakarta Selatan',
                'city' => 'Jakarta',
                'postal_code' => '12730',
                'is_default' => true,
            ]
        );

        if ($firstProduct) {
            Offer::firstOrCreate(
                ['product_id' => $firstProduct->id, 'buyer_id' => $budi->id, 'status' => 'pending'],
                [
                    'offered_price' => 340000,
                    'message' => 'Halo kak, boleh 340rb ya?',
                ]
            );

            if (! ChatMessage::where('product_id', $firstProduct->id)->exists()) {
                ChatMessage::create([
                    'product_id' => $firstProduct->id,
                    'sender_id' => $budi->id,
                    'receiver_id' => $nadia->id,
                    'body' => 'Halo kak, jaket denimnya masih ready? Lebar dada berapa cm ya?',
                    'read_at' => now(),
                ]);
                ChatMessage::create([
                    'product_id' => $firstProduct->id,
                    'sender_id' => $nadia->id,
                    'receiver_id' => $budi->id,
                    'body' => 'Halo masih ready kak! Lebar dada sekitar 55 cm, kondisi mulus banget.',
                    'read_at' => null,
                ]);
            }
        }
    }
}
