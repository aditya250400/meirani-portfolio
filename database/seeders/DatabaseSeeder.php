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
                'email' => 'meiranisitifatimah@gmail.com',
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
        foreach (['TikTok', 'Snapchat', 'Instagram', 'CapCut', 'YouTube', 'LinkedIn', 'Spotify'] as $i => $name) {
            $platforms[$name] = Platform::updateOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name, 'sort_order' => $i]
            );
        }

        // Track contoh (file audio diupload lewat admin)
        $track = Track::updateOrCreate(['title' => 'Lagu Saya'], [
            'artist' => 'Nama Artis',
            'bpm' => 110,
        ]);

        // Settings
        SiteSetting::current()->update([
            'site_name' => 'Meirani Siti Fatimah',
            'hero_title' => 'I Create Beyond the Screen.',
            'tagline' => 'Ideas Into Experiences.',
            'about_title' => 'A Little About Me',
            'about_description' => "I'm Meirani Siti Fatimah, a creative technologist and digital creator passionate about AR design, digital development, and music.

I explore the possibilities of technology and creativity to build experiences, create meaningful work, and bring ideas to life in my own way.",
            'wa_number' => '6289662378492',
            'wa_default_text' => 'Halo Meirani, saya tertarik bekerja sama untuk proyek AR.',
            'is_open_for_freelance' => true,
            'availability_text' => 'Open for freelance',
            'active_track_id' => $track->id,
            'theme_palette' => 'cherry-blossom',
            'font_pair' => 'onest-nunito',
            'default_meta_title' => 'Meirani | Creative Technologist & Digital Creator',
            'default_meta_description' => "Meirani Siti Fatimah is a creative technologist and digital creator specializing in AR design, web and application deployment, and music creation.",
        ]);

        // Social links: [label, url, group, home, footer]
        $links = [
            ['TikTok', 'https://www.tiktok.com/@meiranisitifatimah', 'social', true, true],
            ['Instagram', 'https://www.instagram.com/mrnistfatimah', 'social', true, true],
            ['Snapchat', 'https://www.snapchat.com/@meiranistfatima', 'social', true, true],
            ['YouTube', 'https://www.youtube.com/@mrnistfatimah', 'social', true, false],
            ['LinkedIn', 'https://id.linkedin.com/in/meirani-siti-fatimah-1716aa1ba', 'social', false, false],
            ['TikTok Business', 'https://www.tiktok.com/@bloompixelworks', 'social', false, false],
            ['Template CapCut', 'https://mobile.capcutshare.com/imlv/personal-homepage?publicid=MS4wLjABAAAAtDt8vthkUv-3KhHBMiLKmoTw03tu0ARIZJdK1EN8_kHHQHj6dT3SuVq-llQ-NQIi&language=ID&region=ID&enable_looki=false', 'shop', true, false],
            ['Collshp', 'https://collshp.com/merafx?view=storefront', 'shop', true, false],
            ['Spotify', 'https://open.spotify.com/artist/07C0P3pQLI6ZalEsliWGoS', 'social', false, false],
            ['Saweria', 'https://saweria.co/mrnistfatimah', 'support', false, false],
            ['Email', 'mailto:bloompixelworks@gmail.com', 'social', false, false],
        ];
        foreach ($links as $i => [$label, $url, $group, $home, $footer]) {
            SocialLink::updateOrCreate(['label' => $label], [
                'icon' => SocialLink::guessIcon($url),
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
        $this->call(CatalogSeeder::class);
    }
}
