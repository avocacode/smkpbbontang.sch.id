<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kegiatan
        \App\Models\MediaGallery::create([
            'title' => 'Upacara Bendera Senin Pagi',
            'description' => 'Kegiatan rutin upacara bendera yang dilaksanakan setiap hari Senin untuk menanamkan jiwa nasionalisme.',
            'category' => 'kegiatan',
            'image_url' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop',
            'event_date' => now()->subDays(7),
        ]);

        // Fasilitas
        \App\Models\MediaGallery::create([
            'title' => 'Perpustakaan Digital Modern',
            'description' => 'Perpustakaan sekolah yang dilengkapi dengan komputer dan akses buku digital untuk menunjang literasi siswa.',
            'category' => 'fasilitas',
            'image_url' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop',
            'event_date' => now()->subMonths(1),
        ]);

        // Prestasi
        \App\Models\MediaGallery::create([
            'title' => 'Juara 1 Lomba Futsal Antar Sekolah',
            'description' => 'Tim futsal sekolah berhasil meraih juara pertama dalam turnamen tingkat kota.',
            'category' => 'prestasi',
            'image_url' => 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?q=80&w=2071&auto=format&fit=crop',
            'event_date' => now()->subWeeks(2),
        ]);

        // Lainnya
        \App\Models\MediaGallery::create([
            'title' => 'Taman Sekolah yang Asri',
            'description' => 'Lingkungan sekolah yang hijau dan nyaman untuk belajar.',
            'category' => 'lainnya',
            'image_url' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=2072&auto=format&fit=crop',
            'event_date' => now()->subMonths(3),
        ]);
        
        // More Activity to fill gallery
         \App\Models\MediaGallery::create([
            'title' => 'Pentas Seni Tahunan',
            'description' => 'Ajang kreativitas siswa dalam menampilkan bakat seni tari, musik, dan drama.',
            'category' => 'kegiatan',
            'image_url' => 'https://images.unsplash.com/photo-1514533450685-4493e01d1fdc?q=80&w=1974&auto=format&fit=crop',
            'event_date' => now()->subMonths(2),
        ]);
    }
}
