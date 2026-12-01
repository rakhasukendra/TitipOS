<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            [
                'name' => 'Warung Berkah',
                'address' => 'Jl. Kartasura, Sukoharjo',
                'phone' => '082345678901',
                'email' => 'warungberkah@example.com',
            ],
            [
                'name' => 'Toko Amanah',
                'address' => 'Jl. Slamet Riyadi, Surakarta',
                'phone' => '082345678902',
                'email' => 'tokoamanah@example.com',
            ],
            [
                'name' => 'Kedai Rasa Nusantara',
                'address' => 'Jl. Adi Sucipto, Colomadu',
                'phone' => '082345678903',
                'email' => 'rasanusantara@example.com',
            ],
            [
                'name' => 'Kios Maju Jaya',
                'address' => 'Jl. Solo Baru, Sukoharjo',
                'phone' => '082345678904',
                'email' => 'kiosmaju@example.com',
            ],
            [
                'name' => 'Toko Melati',
                'address' => 'Jl. Baki, Sukoharjo',
                'phone' => '082345678905',
                'email' => 'tokomelati@example.com',
            ],
            [
                'name' => 'Warung Pojok Kampus',
                'address' => 'Jl. Ir. Sutami, Jebres, Surakarta',
                'phone' => '082345678906',
                'email' => 'pojokampus@example.com',
            ],
            [
                'name' => 'Kedai Serba Ada',
                'address' => 'Jl. Dr. Radjiman, Laweyan, Surakarta',
                'phone' => '082345678907',
                'email' => 'serbaada@example.com',
            ],
            [
                'name' => 'Toko Sumber Rejeki',
                'address' => 'Jl. Grogol, Sukoharjo',
                'phone' => '082345678908',
                'email' => 'sumberrejeki@example.com',
            ],
            [
                'name' => 'Toko Bunga Mawar',
                'address' => 'Jl. Merdeka No. 45, Surakarta',
                'phone' => '081234567890',
                'email' => 'toko.bunga@example.com',
            ],
        ];

        foreach ($stores as $store) {
            Store::updateOrCreate(
                ['email' => $store['email']],
                $store
            );
        }
    }
}