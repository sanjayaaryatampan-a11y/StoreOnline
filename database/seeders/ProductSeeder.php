<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Pastikan folder storage/app/public/products ada
        Storage::makeDirectory('public/products');

        $products = [
            [
                'nama' => 'Sepatu Olahraga',
                'deskripsi' => 'Sepatu nyaman untuk olahraga dan jalan santai.',
                'harga' => 350000,
                'stok' => 10,
                'gambar' => 'products/sepatubiru.jpg',
                'category_id' => 1
            ],
            [
                'nama' => 'Jam Tangan Casual',
                'deskripsi' => 'Jam tangan stylish untuk sehari-hari.',
                'harga' => 250000,
                'stok' => 15,
                'gambar' => 'products/jamtangan.jpg',
                'category_id' => 1
            ],
            [
                'nama' => 'Tas Ransel',
                'deskripsi' => 'Tas ransel untuk sekolah atau kantor.',
                'harga' => 400000,
                'stok' => 8,
                'gambar' => 'products/tasransel.jpg',
                'category_id' => 1
            ],
        ];

        foreach ($products as $p) {
            // Jika file gambar belum ada, bisa pakai placeholder dari internet
            if (!Storage::exists('public/' . $p['gambar'])) {
                // Download placeholder image
                $imageData = file_get_contents('storage/app/public/sepatu olahraga.jpeg='.urlencode($p['nama']));
                Storage::put('public/' . $p['gambar'], $imageData);
            }

            Product::create($p);
        }
    }
}
