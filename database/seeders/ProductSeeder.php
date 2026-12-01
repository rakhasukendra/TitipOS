<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $umkm = User::whereHas('role', function ($query) {
            $query->where('slug', 'umkm');
        })->first();

        if (! $umkm) {
            return;
        }

        $products = [
            // Makanan & camilan
            [
                'name' => 'Keripik Pisang Original',
                'description' => 'Keripik pisang renyah rasa original',
                'price' => 10000,
                'stock' => 120,
            ],
            [
                'name' => 'Basreng Pedas',
                'description' => 'Bakso goreng kering dengan bumbu pedas',
                'price' => 10000,
                'stock' => 100,
            ],
            [
                'name' => 'Makaroni Pedas',
                'description' => 'Makaroni renyah dengan bumbu pedas',
                'price' => 5000,
                'stock' => 150,
            ],
            [
                'name' => 'Keripik Singkong Balado',
                'description' => 'Keripik singkong rasa balado',
                'price' => 10000,
                'stock' => 100,
            ],
            [
                'name' => 'Kacang Bawang',
                'description' => 'Kacang goreng gurih dengan bawang',
                'price' => 8000,
                'stock' => 80,
            ],
            [
                'name' => 'Stik Talas',
                'description' => 'Camilan stik talas renyah dan gurih',
                'price' => 7000,
                'stock' => 80,
            ],
            [
                'name' => 'Cookies Cokelat',
                'description' => 'Cookies homemade dengan rasa cokelat',
                'price' => 12000,
                'stock' => 60,
            ],

            // Minuman
            [
                'name' => 'Es Teh Lemon Botol',
                'description' => 'Minuman teh lemon kemasan botol',
                'price' => 8000,
                'stock' => 50,
            ],
            [
                'name' => 'Sirup Jahe Homemade',
                'description' => 'Sirup jahe racikan rumahan',
                'price' => 15000,
                'stock' => 30,
            ],

            // Kerajinan tangan
            [
                'name' => 'Gantungan Kunci Handmade',
                'description' => 'Gantungan kunci kerajinan tangan',
                'price' => 10000,
                'stock' => 40,
            ],
            [
                'name' => 'Pouch Kain',
                'description' => 'Pouch kain multifungsi buatan UMKM',
                'price' => 25000,
                'stock' => 20,
            ],
            [
                'name' => 'Totebag Ecoprint',
                'description' => 'Totebag dengan motif ecoprint handmade',
                'price' => 35000,
                'stock' => 15,
            ],

            // Alat tulis
            [
                'name' => 'Notebook A5',
                'description' => 'Notebook ukuran A5 untuk catatan',
                'price' => 15000,
                'stock' => 40,
            ],
            [
                'name' => 'Pulpen Gel',
                'description' => 'Pulpen gel untuk kebutuhan menulis',
                'price' => 5000,
                'stock' => 100,
            ],

            // Produk handmade
            [
                'name' => 'Lilin Aromaterapi',
                'description' => 'Lilin aromaterapi handmade',
                'price' => 20000,
                'stock' => 25,
            ],

            // Produk bunga (tetap ada variasi produk bunga)
            [
                'name' => 'Bunga Mawar Merah',
                'description' => 'Bunga mawar merah segar',
                'price' => 25000,
                'stock' => 100,
            ],
            [
                'name' => 'Bunga Tulip Pink',
                'description' => 'Bunga tulip pink',
                'price' => 35000,
                'stock' => 50,
            ],
            [
                'name' => 'Bunga Matahari',
                'description' => 'Bunga matahari cerah',
                'price' => 15000,
                'stock' => 150,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                [
                    'umkm_id' => $umkm->id,
                    'name' => $product['name'],
                ],
                $product
            );
        }
    }
}