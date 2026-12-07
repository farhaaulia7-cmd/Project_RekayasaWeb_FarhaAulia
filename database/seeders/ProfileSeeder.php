<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void {
        Profile::firstOrCreate(
            ['id' => 1],
            [
                'nama_toko' => 'Skincare Korea',
                'deskripsi' => 'Skincare Korea merupakan toko yang menyediakan berbagai produk perawatan kulit Korea yang berkualitas untuk menjaga kesehatan dan kecantikan kulit.',
                'alamat' => 'Jakarta, Indonesia',
                'email' => 'skincare@example.com',
                'telepon' => '081234567890',
                'instagram' => '@skincarekorea'
            ]
        );
    }
}