<?php

namespace Database\Seeders;

use App\Enums\CatalogActionType;
use App\Enums\CatalogPriceType;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach (
            [
                ['Services', 'Jasa pembuatan filter, lens, dan efek AR sesuai kebutuhanmu.'],
                ['Digital Products', 'Template dan aset digital yang bisa langsung dipakai.'],
                ['Physical Products', 'Merchandise dan produk fisik bertema AR.'],
            ] as $i => [$name, $description]
        ) {
            $categories[$name] = CatalogCategory::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'sort_order' => $i, 'is_active' => true],
            );
        }

        $items = [
            [
                'title' => 'Jasa Filter TikTok',
                'category' => 'Services',
                'excerpt' => 'Filter TikTok custom untuk brand, event, atau konten kreatormu.',
                'content' => '<p>Saya membuat <strong>filter TikTok</strong> dari konsep sampai siap dipakai.</p><h3>Yang kamu dapat</h3><ul><li>Konsultasi konsep</li><li>Desain dan animasi efek</li><li>Revisi sesuai kesepakatan</li><li>Publikasi ke akun TikTok</li></ul>',
                'price_type' => CatalogPriceType::StartingFrom,
                'price' => 150000,
                'action_type' => CatalogActionType::WhatsApp,
                'whatsapp_message' => 'Halo Meirani, saya tertarik dengan Jasa Filter TikTok.',
                'is_featured' => true,
            ],
            [
                'title' => 'Jasa Lens Snapchat',
                'category' => 'Services',
                'excerpt' => 'Lens Snapchat interaktif untuk campaign dan hiburan.',
                'content' => '<p>Lens Snapchat dengan efek wajah, dunia, atau interaksi sederhana.</p>',
                'price_type' => CatalogPriceType::Custom,
                'price' => null,
                'action_type' => CatalogActionType::WhatsApp,
                'whatsapp_message' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'Template CapCut Pack',
                'category' => 'Digital Products',
                'excerpt' => 'Kumpulan template CapCut siap pakai dengan gaya pastel.',
                'content' => '<p>Paket template CapCut untuk konten harian.</p>',
                'price_type' => CatalogPriceType::Fixed,
                'price' => 49000,
                'action_type' => CatalogActionType::External,
                'action_url' => 'https://collshp.com/merafx?view=storefront',
                'is_featured' => true,
            ],
            [
                'title' => 'Preset Warna Gratis',
                'category' => 'Digital Products',
                'excerpt' => 'Preset warna pastel gratis untuk foto dan video.',
                'content' => '<p>Unduh gratis dan pakai sesukamu.</p>',
                'price_type' => CatalogPriceType::Free,
                'price' => null,
                'action_type' => CatalogActionType::External,
                'action_url' => 'https://collshp.com/merafx?view=storefront',
                'is_featured' => false,
            ],
            [
                'title' => 'Sticker Pack AR',
                'category' => 'Physical Products',
                'excerpt' => 'Stiker fisik dengan QR yang membuka efek AR.',
                'content' => '<p>Stiker bertema bunga dan piksel. Scan untuk mencoba efeknya.</p>',
                'price_type' => CatalogPriceType::Fixed,
                'price' => 25000,
                'action_type' => CatalogActionType::WhatsApp,
                'whatsapp_message' => 'Halo Meirani, saya mau pesan Sticker Pack AR.',
                'is_featured' => false,
            ],
        ];

        foreach ($items as $i => $row) {
            $category = $categories[$row['category']];
            unset($row['category']);

            CatalogItem::updateOrCreate(
                ['title' => $row['title']],
                $row + ['category_id' => $category->id, 'sort_order' => $i, 'is_active' => true],
            );
        }
    }
}
