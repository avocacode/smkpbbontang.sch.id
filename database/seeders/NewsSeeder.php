<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::first();

        // Berita 1
        \App\Models\News::create([
            'title' => 'Siswa Sekolah Cendekia Raih Medali Emas Olimpiade Sains Nasional',
            'slug' => 'siswa-sekolah-cendekia-raih-medali-emas-osn',
            'content' => '<p>Prestasi membanggakan kembali ditorehkan oleh siswa Sekolah Cendekia. Ananda Rizky Pratama berhasil meraih medali emas dalam ajang Olimpiade Sains Nasional (OSN) tingkat SMA yang diselenggarakan di Jakarta pekan lalu.</p><p>Keberhasilan ini tidak lepas dari kerja keras Ananda dan bimbingan intensif dari para guru. Kepala Sekolah Cendekia menyampaikan apresiasi setinggi-tingginya atas pencapaian ini.</p>',
            'thumbnail' => 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop',
            'category' => 'prestasi',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $admin ? $admin->id : 1,
            'tags' => ['prestasi', 'osn', 'sains'],
        ]);

        // Berita 2
        \App\Models\News::create([
            'title' => 'Kunjungan Edukasi ke Museum Nasional',
            'slug' => 'kunjungan-edukasi-ke-museum-nasional',
            'content' => '<p>Dalam rangka memperkaya wawasan sejarah dan budaya, siswa kelas X mengadakan kunjungan edukasi ke Museum Nasional. Kegiatan ini bertujuan untuk memberikan pengalaman belajar langsung di luar kelas.</p><p>Para siswa tampak antusias mengamati berbagai koleksi bersejarah dan mendengarkan penjelasan dari pemandu museum.</p>',
            'thumbnail' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop',
            'category' => 'kegiatan',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'author_id' => $admin ? $admin->id : 1,
            'tags' => ['kegiatan', 'outing class', 'sejarah'],
        ]);

        // Pengumuman 1
        \App\Models\News::create([
            'title' => 'Jadwal Libur Semester Ganjil',
            'slug' => 'jadwal-libur-semester-ganjil',
            'content' => '<p>Diberitahukan kepada seluruh siswa dan orang tua wali murid bahwa libur semester ganjil akan dimulai pada tanggal 20 Desember 2023 hingga 2 Januari 2024. Kegiatan belajar mengajar akan kembali efektif pada tanggal 3 Januari 2024.</p>',
            'category' => 'pengumuman',
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'author_id' => $admin ? $admin->id : 1,
            'tags' => ['pengumuman', 'libur', 'akademik'],
        ]);

         // Pengumuman 2
        \App\Models\News::create([
            'title' => 'Penerimaan Peserta Didik Baru (PPDB) Telah Dibuka',
            'slug' => 'ppdb-telah-dibuka',
            'content' => '<p>Sekolah Cendekia membuka pendaftaran peserta didik baru untuk tahun ajaran mendatang. Segera daftarkan putra-putri Anda dan dapatkan penawaran menarik untuk pendaftar gelombang pertama.</p>',
            'category' => 'pengumuman',
            'status' => 'published',
            'published_at' => now()->subWeeks(1),
            'author_id' => $admin ? $admin->id : 1,
            'tags' => ['pengumuman', 'ppdb', 'pendaftaran'],
        ]);
    }
}
