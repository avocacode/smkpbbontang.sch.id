<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SchoolProfile::truncate();
        SchoolProfile::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Sejarah dan Profil Sekolah Cendekia',
                'history' => 'Sekolah Cendekia didirikan pada tahun 1990 atas prakarsa para tokoh pendidikan yang peduli terhadap peningkatan kualitas sumber daya manusia di lingkungan sekitar. Berawal dari sebuah bangunan sederhana dengan tiga ruang kelas, sekolah ini terus berkembang seiring dengan kepercayaan masyarakat yang semakin meningkat. Pada tahun 2005, Sekolah Cendekia resmi mendapatkan status akreditasi A dan menjadi salah satu sekolah rujukan di tingkat provinsi. Dengan komitmen yang kuat untuk mencetak generasi yang cerdas dan berkarakter, sekolah ini terus melakukan inovasi dalam metode pembelajaran dan pengembangan fasilitas.',
                'vision' => 'Menjadi lembaga pendidikan terdepan yang menghasilkan lulusan berakhlak mulia, cerdas, kreatif, dan berwawasan global.',
                'mission' => "Menanamkan nilai-nilai keimanan dan ketakwaan kepada Tuhan Yang Maha Esa.\nMelaksanakan pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan.\nMengembangkan potensi peserta didik secara optimal, baik akademik maupun non-akademik.\nMembangun kerjasama yang harmonis antar warga sekolah, orang tua, dan masyarakat.",
                'image_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop',
            ]
        );
    }
}
