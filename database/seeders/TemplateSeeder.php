<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        Template::updateOrCreate(['slug' => 'wedding-elegant'], [
            'name' => 'Wedding Elegant',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-elegant.svg',
            'html_path' => 'invitations.templates.wedding-elegant.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#D4AF37', 'secondary' => '#1a1a2e', 'accent' => '#f5f0e1'],
                ['primary' => '#C9B037', 'secondary' => '#2d132c', 'accent' => '#faf0e6'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-rustic'], [
            'name' => 'Wedding Rustic',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-rustic.svg',
            'html_path' => 'invitations.templates.wedding-rustic.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#8B6914', 'secondary' => '#2c1810', 'accent' => '#f4e8d1'],
                ['primary' => '#6B4423', 'secondary' => '#1a0f0a', 'accent' => '#e8d5b7'],
            ],
            'is_premium' => true,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'birthday-fun'], [
            'name' => 'Birthday Fun',
            'category' => 'birthday',
            'thumbnail' => 'template-thumbnails/birthday-fun.svg',
            'html_path' => 'invitations.templates.birthday-fun.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#FF6B6B', 'secondary' => '#4ECDC4', 'accent' => '#FFE66D'],
                ['primary' => '#7C4DFF', 'secondary' => '#00BCD4', 'accent' => '#FF9800'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-minimalist'], [
            'name' => 'Wedding Minimalist',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-minimalist.svg',
            'html_path' => 'invitations.templates.wedding-minimalist.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#000000', 'secondary' => '#fafaf9', 'accent' => '#a8a29e'],
                ['primary' => '#1a1a1a', 'secondary' => '#ffffff', 'accent' => '#9ca3af'],
            ],
            'is_premium' => true,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-peach'], [
            'name' => 'Wedding Peach Garden',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-peach.svg',
            'html_path' => 'invitations.templates.wedding-peach.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#E89570', 'secondary' => '#FFF7F2', 'accent' => '#D97979'],
                ['primary' => '#F6B494', 'secondary' => '#FFFFFF', 'accent' => '#9C6246'],
            ],
            'is_premium' => true,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-gnv1'], [
            'name' => 'Wedding GNV1',
            'category' => 'wedding',
            'thumbnail' => null,
            'html_path' => 'invitations.templates.wedding-gnv1.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#BE123C', 'secondary' => '#111827', 'accent' => '#FCE7F3'],
                ['primary' => '#7F1D1D', 'secondary' => '#0F172A', 'accent' => '#FFE4E6'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-gnv2'], [
            'name' => 'Wedding GNV2',
            'category' => 'wedding',
            'thumbnail' => null,
            'html_path' => 'invitations.templates.wedding-gnv2.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#9fbfd6', 'secondary' => '#000000', 'accent' => '#e2f1ff'],
                ['primary' => '#89adc6', 'secondary' => '#111827', 'accent' => '#f4faff'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-gnv3'], [
            'name' => 'Wedding GNV3',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-gnv3.svg',
            'html_path' => 'invitations.templates.wedding-gnv3.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#E3B5BE', 'secondary' => '#494949', 'accent' => '#F7D7D1'],
                ['primary' => '#F7D7D1', 'secondary' => '#242223', 'accent' => '#FFF5F5'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-gnv3-butter'], [
            'name' => 'Wedding GNV3 Butter',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-gnv3-butter.svg',
            'html_path' => 'invitations.templates.wedding-gnv3-butter.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#F2CF66', 'secondary' => '#4E3F24', 'accent' => '#FFFDF5'],
                ['primary' => '#D9A73E', 'secondary' => '#FEF6D8', 'accent' => '#FBEEC1'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-floral'], [
            'name' => 'Wedding Floral',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-floral.svg',
            'html_path' => 'invitations.templates.wedding-floral.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#721C2C', 'secondary' => '#4A0E17', 'accent' => '#F5DDE2'],
                ['primary' => '#800020', 'secondary' => '#30070D', 'accent' => '#FAF0F2'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-rustic-burgundy'], [
            'name' => 'Wedding Rustic Burgundy',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-rustic-burgundy.svg',
            'html_path' => 'invitations.templates.wedding-rustic-burgundy.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#6b0000', 'secondary' => '#3a0000', 'accent' => '#fcd5d9'],
                ['primary' => '#721C2C', 'secondary' => '#1a0000', 'accent' => '#FAF0F2'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-rustic-slate'], [
            'name' => 'Wedding Rustic Slate',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-rustic-slate.svg',
            'html_path' => 'invitations.templates.wedding-rustic-slate.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#222831', 'secondary' => '#393E46', 'accent' => '#DFD0B8'],
                ['primary' => '#393E46', 'secondary' => '#948979', 'accent' => '#DFD0B8'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-rustic-aqua'], [
            'name' => 'Wedding Rustic Aqua',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-rustic-aqua.svg',
            'html_path' => 'invitations.templates.wedding-rustic-aqua.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#0284C7', 'secondary' => '#22D3EE', 'accent' => '#E0F7FA'],
                ['primary' => '#0369A1', 'secondary' => '#06B6D4', 'accent' => '#FFFFFF'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-eternal-noir'], [
            'name' => 'Wedding Eternal Noir',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-eternal-noir.svg',
            'html_path' => 'invitations.templates.wedding-eternal-noir.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#1c1a17', 'secondary' => '#b8975a', 'accent' => '#2b2b2b'],
                ['primary' => '#12110f', 'secondary' => '#d4af37', 'accent' => '#3a3a3a'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-elegant-2'], [
            'name' => 'Wedding Elegant 2',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-elegant-2.svg',
            'html_path' => 'invitations.templates.wedding-elegnat-2.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#1c1c1c', 'secondary' => '#85693b', 'accent' => '#cbb99f'],
                ['primary' => '#262626', 'secondary' => '#c9a96a', 'accent' => '#ece1cc'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-flowers'], [
            'name' => 'Wedding Flowers',
            'category' => 'wedding',
            'thumbnail' => null,
            'html_path' => 'invitations.templates.wedding-folwers.index',
            'render_mode' => Template::RENDER_MODE_BLADE,
            'color_schemes' => [
                ['primary' => '#577477', 'secondary' => '#F8FAF5', 'accent' => '#257046'],
                ['primary' => '#287047', 'secondary' => '#EEF1EB', 'accent' => '#D9E4D8'],
            ],
            'is_premium' => true,
            'is_active' => true,
        ]);

        Template::updateOrCreate(['slug' => 'wedding-builder-atelier'], [
            'name' => 'Wedding Builder Atelier',
            'category' => 'wedding',
            'thumbnail' => 'template-thumbnails/wedding-peach.svg',
            'render_mode' => Template::RENDER_MODE_BUILDER,
            'html_path' => null,
            'builder_layout' => 'gnv2-signature',
            'builder_config' => Template::normalizeBuilderConfig([
                'theme' => [
                    'primary' => '#9FBFD6',
                    'secondary' => '#9FBFD6',
                    'accent' => '#DCECF8',
                    'background' => '#000000',
                    'text' => '#FFFFFF',
                    'heading_font' => 'playfair',
                    'body_font' => 'inter',
                    'spacing' => 'comfortable',
                    'radius' => 'rounded',
                ],
                'sections' => [
                    ['key' => 'hero', 'enabled' => true, 'variant' => 'cover-split', 'sort_order' => 1, 'settings' => []],
                    ['key' => 'couple', 'enabled' => true, 'variant' => 'side-by-side', 'sort_order' => 2, 'settings' => []],
                    ['key' => 'event_schedule', 'enabled' => true, 'variant' => 'timeline', 'sort_order' => 3, 'settings' => []],
                    ['key' => 'gallery', 'enabled' => true, 'variant' => 'mosaic', 'sort_order' => 4, 'settings' => []],
                    ['key' => 'love_story', 'enabled' => true, 'variant' => 'cards', 'sort_order' => 5, 'settings' => []],
                    ['key' => 'gift', 'enabled' => true, 'variant' => 'cards', 'sort_order' => 6, 'settings' => []],
                    ['key' => 'rsvp', 'enabled' => true, 'variant' => 'panel', 'sort_order' => 7, 'settings' => []],
                    ['key' => 'wishes', 'enabled' => true, 'variant' => 'feed', 'sort_order' => 8, 'settings' => []],
                    ['key' => 'map', 'enabled' => true, 'variant' => 'card', 'sort_order' => 9, 'settings' => []],
                    ['key' => 'footer', 'enabled' => true, 'variant' => 'signature', 'sort_order' => 10, 'settings' => []],
                ],
                'content_rules' => [
                    'supported_event_types' => ['wedding'],
                    'features' => [
                        'gallery' => true,
                        'love_story' => true,
                        'gift' => true,
                        'livestream' => true,
                    ],
                ],
            ], 'wedding'),
            'schema_version' => 1,
            'color_schemes' => [
                ['primary' => '#9FBFD6', 'secondary' => '#000000', 'accent' => '#DCECF8'],
            ],
            'is_premium' => false,
            'is_active' => true,
        ]);
    }
}
