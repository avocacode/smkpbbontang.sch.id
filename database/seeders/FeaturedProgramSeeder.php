<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeaturedProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\FeaturedProgram::create([
            'title' => 'Kurikulum Internasional',
            'description' => 'Mengadopsi standar global (Cambridge/IB) untuk mempersiapkan siswa bersaing di kancah internasional dengan kemampuan bahasa asing yang mumpuni.',
            'icon' => 'language',
        ]);

        \App\Models\FeaturedProgram::create([
            'title' => 'Ekstrakurikuler Beragam',
            'description' => 'Lebih dari 20 pilihan ekstrakurikuler mulai dari robotik, seni, olahraga, hingga jurnalistik untuk mengembangkan bakat dan minat siswa.',
            'icon' => 'trophy',
        ]);

        \App\Models\FeaturedProgram::create([
            'title' => 'Fasilitas Lengkap',
            'description' => 'Laboratorium sains modern, perpustakaan digital, smart classroom, dan fasilitas olahraga berstandar nasional untuk menunjang pembelajaran.',
            'icon' => 'menu_book',
        ]);
    }
}
