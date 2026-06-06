<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cabang;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        OrderItem::truncate();
        Order::truncate();
        Cabang::truncate();
        Product::truncate();
        Category::truncate();
        \App\Models\Inventory::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        User::where('email', 'admin@kopisiku.com')->delete();
        User::where('email', 'admin@sdm.com')->delete();
        User::where('email', 'owner@sdm.com')->delete();

        // 00. Admin User SDM Pusat Kaos Kaki
        User::create([
            'name' => 'Admin SDM Pusat Kaos Kaki',
            'email' => 'admin@sdm.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        // 00. Owner User SDM Pusat Kaos Kaki
        User::create([
            'name' => 'Bos SDM Pusat Kaos Kaki',
            'email' => 'owner@sdm.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // 0. Inventories (Stok Bahan Baku Kaos Kaki)
        \App\Models\Inventory::create([
            'name' => 'Benang Katun Combed Premium',
            'unit' => 'kg',
            'quantity' => 150,
            'low_stock_threshold' => 30,
        ]);
        \App\Models\Inventory::create([
            'name' => 'Benang Spandex Lycra',
            'unit' => 'kg',
            'quantity' => 15, // This will trigger red alert because threshold is 20
            'low_stock_threshold' => 20,
        ]);
        \App\Models\Inventory::create([
            'name' => 'Karet Elastis High Stretch',
            'unit' => 'pack',
            'quantity' => 50,
            'low_stock_threshold' => 10,
        ]);

        // 1. Categories (Kategori Kaos Kaki)
        $categories = [
            ['name' => 'Kaos Kaki Sekolah', 'slug' => 'kaos-kaki-sekolah', 'description' => 'Kaos kaki sekolah berkualitas tinggi, tebal, dan tahan lama.'],
            ['name' => 'Kaos Kaki Olahraga', 'slug' => 'kaos-kaki-olahraga', 'description' => 'Kaos kaki olahraga dengan fitur anti-slip dan sirkulasi udara maksimal.'],
            ['name' => 'Kaos Kaki Kantor', 'slug' => 'kaos-kaki-kantor', 'description' => 'Kaos kaki formal elegan dengan serat bambu anti bakteri.'],
            ['name' => 'Kaos Kaki Kasual', 'slug' => 'kaos-kaki-kasual', 'description' => 'Kaos kaki santai dengan berbagai macam motif trendi.'],
        ];

        foreach ($categories as $cat) {
            $category = Category::create($cat);

            // 2. Products for each category
            if ($cat['name'] === 'Kaos Kaki Sekolah') {
                Product::create([
                    'category_id' => $category->id,
                    'name' => 'Kaos Kaki Sekolah SD-SMP-SMA Putih Polos',
                    'slug' => 'kaos-kaki-sekolah-sd-smp-sma-putih-polos',
                    'price' => 12000,
                    'description' => 'Kaos kaki sekolah putih polos dengan bahan katun tebal, nyaman dipakai seharian.',
                    'roast_level' => 'All Size',
                    'image' => 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?w=500&q=80',
                ]);
                Product::create([
                    'category_id' => $category->id,
                    'name' => 'Kaos Kaki Sekolah Hitam Polos Premium',
                    'slug' => 'kaos-kaki-sekolah-hitam-polos-premium',
                    'price' => 12500,
                    'description' => 'Kaos kaki sekolah hitam polos dengan tapak hitam antislip dan tidak mudah kendur.',
                    'roast_level' => 'All Size',
                    'image' => 'https://images.unsplash.com/photo-1580975605335-e1c981ccff5e?w=500&q=80',
                ]);
            }

            if ($cat['name'] === 'Kaos Kaki Olahraga') {
                Product::create([
                    'category_id' => $category->id,
                    'name' => 'Kaos Kaki Sport Anti-Slip Grip Neo',
                    'slug' => 'kaos-kaki-sport-anti-slip-grip-neo',
                    'price' => 25000,
                    'description' => 'Kaos kaki olahraga dengan bintik karet anti-slip di bagian tapak, sangat cocok untuk sepak bola dan basket.',
                    'roast_level' => 'L-XL',
                    'image' => 'https://images.unsplash.com/photo-1611312449408-fcece27cdbb7?w=500&q=80',
                ]);
            }

            if ($cat['name'] === 'Kaos Kaki Kantor') {
                Product::create([
                    'category_id' => $category->id,
                    'name' => 'Kaos Kaki Formal Bamboo Premium',
                    'slug' => 'kaos-kaki-formal-bamboo-premium',
                    'price' => 22000,
                    'description' => 'Kaos kaki rajut formal pria terbuat dari serat bambu alami yang sangat lembut dan anti bau.',
                    'roast_level' => 'M-L',
                    'image' => 'https://images.unsplash.com/photo-1596701048689-118831349f7e?w=500&q=80',
                ]);
            }
        }

        // 3. Cabang / Distribusi
        $cabangs = [
            [
                'number' => 'Tangerang (Pusat)',
                'status' => 'available',
                'address' => 'Perum Taman Walet, Sindangsari, Pasar Kemis, Tangerang, Banten',
                'latitude' => '-6.1601',
                'longitude' => '106.5379'
            ],
        ];

        foreach ($cabangs as $cab) {
            Cabang::create($cab);
        }

        // 4. Sample Order
        $order = Order::create([
            'cabang_id' => 1,
            'customer_name' => 'Budi Santoso (Toko Sukses)',
            'total_price' => 120000,
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'QRIS Transfer',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 1, // Putih Polos
            'quantity' => 10,
            'price' => 12000,
        ]);
    }
}
