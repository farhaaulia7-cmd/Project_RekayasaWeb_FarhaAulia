<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void {
        $data = [
            [
                'nama' => 'Facial Cleanser',
                'gambar' => 'cleanser.jpg',
                'deskripsi' => 'Membersihkan wajah dari kotoran dan minyak.',
                'harga' => 85000,
            ],
            [
                'nama' => 'Facial Toner',
                'gambar' => 'toner.jpg',
                'deskripsi' => 'Membantu menjaga kelembapan kulit wajah.',
                'harga' => 95000,
            ],
            [
                'nama' => 'Face Serum',
                'gambar' => 'serum.jpg',
                'deskripsi' => 'Membantu merawat kulit wajah.',
                'harga' => 150000,
            ],
            [
                'nama' => 'Moisturizer',
                'gambar' => 'moisturizer.jpg',
                'deskripsi' => 'Membantu menjaga kelembapan kulit.',
                'harga' => 120000,
            ],
            [
                'nama' => 'Sunscreen',
                'gambar' => 'sunscreen.jpg',
                'deskripsi' => 'Membantu melindungi kulit dari sinar matahari.',
                'harga' => 110000,
            ],
            [
                'nama' => 'Sheet Mask',
                'gambar' => 'mask.jpg',
                'deskripsi' => 'Membantu memberikan kelembapan pada kulit.',
                'harga' => 25000,
            ],
        ];

        foreach ($data as $item) {
            Gallery::firstOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}