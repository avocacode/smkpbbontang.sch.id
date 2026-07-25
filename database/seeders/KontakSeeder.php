<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KontakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SchoolContact::create([
            'address' => 'Jl. Pendidikan No. 123, Jakarta Selatan, 12345',
            'phone' => '(021) 123-4567 / 0812-3456-7890',
            'email' => 'info@sekolahcendekia.sch.id',
            'instagram_url' => 'https://instagram.com/sekolahcendekia',
            'youtube_url' => 'https://youtube.com/sekolahcendekia',
            'facebook_url' => 'https://facebook.com/sekolahcendekia',
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126915.22153835667!2d106.77258410065096!3d-6.244342419022379!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3c2f94b159d%3A0x6a0d0d885a034292!2sSouth%20Jakarta%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid',
        ]);
    }
}
