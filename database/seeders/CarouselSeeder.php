<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Carousel::create([
            'title' => 'Selamat Datang di Sekolah Cendekia',
            'description' => 'Mewujudkan generasi cerdas, berkarakter, dan inovatif untuk masa depan yang gemilang.',
            'image_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\Carousel::create([
            'title' => 'Pendaftaran Siswa Baru (PPDB) 2024/2025',
            'description' => 'Bergabunglah bersama kami dan temukan potensi terbaik putra-putri Anda.',
            'image_url' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=2070&auto=format&fit=crop',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\Carousel::create([
            'title' => 'Fasilitas Belajar Modern & Lengkap',
            'description' => 'Lingkungan belajar yang kondusif dengan dukungan teknologi terkini untuk menunjang kreativitas siswa.',
            'image_url' => 'https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=2070&auto=format&fit=crop',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}
