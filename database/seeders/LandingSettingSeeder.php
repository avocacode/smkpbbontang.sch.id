<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LandingSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\LandingSetting::create([
            // General
            'school_name' => 'Sekolah Cendekia',
            'page_title' => 'Sekolah Unggul',
            'accreditation_text' => 'Terakreditasi A Unggul',

            // Hero Section
            'hero_title' => 'Sekolah Unggul, Berprestasi, dan Berkarakter',
            'hero_description' => 'Mewujudkan generasi masa depan yang cerdas dan berakhlak mulia melalui pendidikan holistik yang berpusat pada siswa, didukung teknologi modern dan tenaga pengajar profesional.',
            'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA2_-W2CQVpzwuLCFzoxcpHwhqK_y-HqhbjcM_nXf2HCFBg8uaAqgOISE93coU7RIaJpH8R1EoZE9T96IKfOzCNoBLueR2nw8sd__MymCCVgB5Fq1slo1jsUrDZly56itRJA2AAk7T7RgMr0jO_l7HHE2pwpMh8O5kCf6bzOUEZ6urT6F5gjG4cVgtXZ4xO6GP5-0zWTjiHFEj1bT9AVeElSEqeJjSfsyc-cpsz4GIjlvTqt3AB77xYZ4L3NBHKzx0FyHqhnEKRQCNW',
            
            // Welcome Section
            'welcome_title' => 'Membangun Karakter, Mengukir Prestasi',
            'welcome_message' => '"Selamat datang di website resmi Sekolah Cendekia. Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, inklusif, dan menantang. Visi kami adalah melahirkan pemimpin masa depan yang tidak hanya cerdas secara akademis, tetapi juga memiliki integritas moral yang tinggi dan kepedulian sosial."',
            'headmaster_name' => 'Dr. Budi Santoso, M.Pd',
            'headmaster_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCFOOy3OPc7_P7PxyhbE9cXQtDJVwR5d5NmYfCrbRAHlXP6B_vIAsVEKcn-u70FpktjLOwQ_vkDymKvJJI3G43ZB9ThAPifQ2XvyMxsUbII6thgwnk2EQAZrIDs2vFHemql8yWJ8MPq8en610eQVz1JFIEG_L1mTKVvJZGMrzfuaIIIGmd0I6ExYnT5sNvWgzp0pohEkdafS1yF7GUV5-pGiaZ2dXit4hwb4Hr9yyceotAmeRCpI5qca4R2i29w8m32nbM_RSz0hgrN',

            // CTA Section
            'cta_title' => 'Siap Menjadi Bagian dari Keluarga Besar Kami?',
            'cta_description' => 'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2024/2025 telah dibuka. Segera daftarkan putra-putri Anda.',
            'cta_url' => '#',
            'cta_text' => 'Daftar Sekarang',

            // Login Page
            'login_title' => 'Selamat Datang Kembali',
            'login_description' => 'Silakan masuk ke portal akademik.',
            'login_hero_title' => 'Pendidikan Berkualitas untuk Masa Depan Cerah',
            'login_hero_description' => 'Sistem Informasi Sekolah terpadu memudahkan siswa, guru, dan orang tua dalam mengakses informasi akademik secara real-time.',
        ]);
    }
}
