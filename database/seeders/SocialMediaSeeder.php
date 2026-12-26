<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SocialMedia;

class SocialMediaSeeder extends Seeder
{
    public function run(): void
    {
        // Eski verileri temizle ki her çalıştırdığında üstüne eklemesin
        SocialMedia::truncate();

        $data = [
            ['name' => 'Twitter', 'icon_class' => 'ri-twitter-x-line'],
            ['name' => 'Instagram', 'icon_class' => 'ri-instagram-line'],
            ['name' => 'YouTube', 'icon_class' => 'ri-youtube-line'],
            ['name' => 'LinkedIn', 'icon_class' => 'ri-linkedin-box-line'],
            ['name' => 'Facebook', 'icon_class' => 'ri-facebook-fill'],
            ['name' => 'Behance', 'icon_class' => 'ri-behance-fill'],
            ['name' => 'WhatsApp', 'icon_class' => 'ri-whatsapp-line'],
            ['name' => 'Pinterest', 'icon_class' => 'ri-pinterest-line'],
        ];

        foreach ($data as $item) {
            SocialMedia::create($item);
        }
    }
}