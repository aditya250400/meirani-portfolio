<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\{Brand, Platform, Post, Project, SiteSetting, SocialLink, Track, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (ambil dari .env supaya password tidak masuk repo)
        // Admin accounts
        $admins = [
            [
                'name' => 'Muhamad Rizki Aditya',
                'email' => 'muhamadrizkiaditya32@gmail.com',
                'password' => env('ADMIN_RIZKI_PASSWORD'),
            ],
            [
                'name' => 'Meirani Siti Fatimah',
                'email' => 'siti@gmail.com',
                'password' => env('ADMIN_MEIRANI_PASSWORD'),
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => \Illuminate\Support\Facades\Hash::make($admin['password']),
                ]
            );
        }

        // Platform
        $platforms = [];
        foreach (['TikTok', 'Snapchat', 'Instagram', 'CapCut'] as $i => $name) {
            $platforms[$name] = Platform::updateOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name, 'sort_order' => $i]
            );
        }

        // Track contoh (file audio diupload lewat admin)
        $track = Track::updateOrCreate(['title' => 'Contoh Lagu Bebas Royalti'], [
            'artist' => 'Nama Artis',
            'bpm' => 110,
            'source_url' => '#',
            'license_note' => 'Isi bukti lisensi di sini',
        ]);

        // Settings
        SiteSetting::current()->update([
            'site_name' => 'Meirani Siti Fatimah',
            'hero_title' => 'Halo, saya Meirani.',
            'tagline' => 'AR Experience Developer · Creative Technologist · Digital Creator',
            'about_title' => 'Halo, saya Meirani.',
            'about_description' => 'Saya membuat filter, lens, dan pengalaman AR yang bisa dicoba langsung di TikTok dan Snapchat. Teks ini nanti diganti dengan ceritamu sendiri.',
            'wa_number' => '628000000000',
            'wa_default_text' => 'Halo Meirani, saya tertarik bekerja sama untuk proyek AR.',
            'is_open_for_freelance' => true,
            'availability_text' => 'Open for freelance',
            'active_track_id' => $track->id,
            'theme_palette' => 'blush-orchid',
            'font_pair' => 'default',
            'default_meta_title' => 'Meirani | AR Experience Developer',
            'default_meta_description' => 'Portofolio filter dan lens AR untuk TikTok dan Snapchat.',
        ]);

        // Social links: [label, url, group, home, footer]
        $links = [
            ['TikTok', '#', 'social', true, true],
            ['Instagram', '#', 'social', true, true],
            ['Snapchat', '#', 'social', true, true],
            ['YouTube', '#', 'social', true, true],
            ['LinkedIn', '#', 'social', false, true],
            ['TikTok Business', '#', 'social', false, false],
            ['Template CapCut', '#', 'shop', true, false],
            ['Collshp', 'https://collshp.com/merafx?view=storefront', 'shop', true, false],
            ['Spotify', '#', 'social', false, true],
            ['Saweria', '#', 'support', false, true],
            ['Email', 'mailto:bloompixelworks@gmail.com', 'social', false, true],
        ];
        foreach ($links as $i => [$label, $url, $group, $home, $footer]) {
            SocialLink::updateOrCreate(['label' => $label], [
                'url' => $url,
                'group' => $group,
                'sort_order' => $i,
                'is_active' => true,
                'show_on_home' => $home,
                'show_on_footer' => $footer,
            ]);
        }

        // Brands
        Brand::updateOrCreate(['name' => 'BloomPixel Works'], [
            'description' => 'Studio karya AR dan template.',
            'url' => '#',
            'sort_order' => 0,
        ]);
        Brand::updateOrCreate(['name' => 'Merafa Savory'], [
            'description' => 'Brand kedua.',
            'url' => '#',
            'sort_order' => 1,
        ]);

        // Projects contoh
        $projects = [
            ['Glow Petals', 'glow-petals', 'TikTok', '2025', true],
            ['Pastel Aura', 'pastel-aura', 'Snapchat', '2025', true],
            ['Sparkle Frame', 'sparkle-frame', 'Instagram', '2024', true],
            ['Bloom Template', 'bloom-template', 'CapCut', '2024', false],
        ];
        foreach ($projects as $i => [$title, $slug, $platform, $year, $featured]) {
            Project::updateOrCreate(['slug' => $slug], [
                'platform_id' => $platforms[$platform]->id,
                'title' => $title,
                'year' => $year,
                'role' => 'AR Developer',
                'summary' => 'Ringkasan singkat untuk kartu proyek.',
                'description' => '<p>Studi kasus singkat tentang proyek ini.</p>',
                'tools' => ['Lens Studio', 'Blender'],
                'youtube_url' => null,
                'try_url' => '#',
                'is_featured' => $featured,
                'sort_order' => $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subDays(10 - $i),
            ]);
        }

        // Posts contoh
        Post::updateOrCreate(['slug' => 'tips-audio-beat'], [
            'title' => 'Tips Membuat Animasi Mengikuti Beat',
            'excerpt' => 'Cara sederhana menyinkronkan animasi dengan musik.',
            'body' => '<p>Isi artikel contoh.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDays(3),
        ]);
    }
}
