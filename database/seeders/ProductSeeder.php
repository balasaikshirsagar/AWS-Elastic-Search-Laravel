<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::withoutEvents(fn() => Product::truncate());

        $products = [
            ['name' => 'Sony WH-1000XM5 Headphones',    'description' => 'Industry-leading noise cancellation with 30-hour battery.',          'category' => 'Electronics', 'brand' => 'Sony',      'tags' => ['wireless','noise-canceling'], 'price' => 24999, 'stock' => 45, 'rating' => 4.8, 'sku' => 'SNY-WH1000XM5'],
            ['name' => 'Apple AirPods Pro 2nd Gen',      'description' => 'Active noise cancellation and Personalized Spatial Audio.',          'category' => 'Electronics', 'brand' => 'Apple',     'tags' => ['wireless','earbuds'],         'price' => 19999, 'stock' => 80, 'rating' => 4.7, 'sku' => 'APL-APPRO2'],
            ['name' => 'Samsung 65" QLED 4K Smart TV',   'description' => 'Quantum Dot technology with stunning 4K picture quality.',           'category' => 'Electronics', 'brand' => 'Samsung',   'tags' => ['tv','4k','smart-tv'],         'price' => 89999, 'stock' => 12, 'rating' => 4.6, 'sku' => 'SMG-TV65QLED'],
            ['name' => 'Logitech MX Master 3S Mouse',    'description' => 'Ultra-fast MagSpeed scrolling with 8K DPI precision sensor.',        'category' => 'Electronics', 'brand' => 'Logitech',  'tags' => ['mouse','wireless'],           'price' => 8999,  'stock' => 130,'rating' => 4.9, 'sku' => 'LGT-MXM3S'],
            ['name' => 'MacBook Air M3 13-inch',         'description' => 'Supercharged by M3 chip with 18-hour battery life.',                 'category' => 'Laptops',     'brand' => 'Apple',     'tags' => ['laptop','apple','m3'],        'price' => 114900,'stock' => 25, 'rating' => 4.9, 'sku' => 'APL-MBA13M3'],
            ['name' => 'Dell XPS 15 2024',               'description' => 'Intel Core i7, RTX 4060, 16GB RAM, 15.6 OLED display.',             'category' => 'Laptops',     'brand' => 'Dell',      'tags' => ['laptop','gaming','oled'],     'price' => 139999,'stock' => 15, 'rating' => 4.7, 'sku' => 'DLL-XPS15-24'],
            ['name' => 'Samsung Galaxy S24 Ultra',       'description' => '200MP camera, built-in S Pen, Snapdragon 8 Gen 3.',                  'category' => 'Smartphones', 'brand' => 'Samsung',   'tags' => ['smartphone','flagship'],      'price' => 129999,'stock' => 50, 'rating' => 4.8, 'sku' => 'SMG-S24U'],
            ['name' => 'iPhone 15 Pro',                  'description' => 'A17 Pro chip, titanium design, 48MP main camera.',                   'category' => 'Smartphones', 'brand' => 'Apple',     'tags' => ['smartphone','ios'],           'price' => 134900,'stock' => 60, 'rating' => 4.8, 'sku' => 'APL-IP15PRO'],
            ['name' => 'Dyson V15 Detect Vacuum',        'description' => 'Laser dust detection and piezo sensor for intelligent power.',       'category' => 'Home',        'brand' => 'Dyson',     'tags' => ['vacuum','cordless'],          'price' => 49999, 'stock' => 22, 'rating' => 4.7, 'sku' => 'DYS-V15DET'],
            ['name' => 'Instant Pot Duo 7-in-1',         'description' => 'Pressure cooker, slow cooker, rice cooker all in one.',             'category' => 'Home',        'brand' => 'Instant Pot','tags' => ['kitchen','multi-cooker'],    'price' => 7999,  'stock' => 110,'rating' => 4.7, 'sku' => 'IP-DUO7'],
            ['name' => 'Clean Code - Robert C. Martin',  'description' => 'A handbook of agile software craftsmanship.',                        'category' => 'Books',       'brand' => 'Prentice Hall','tags' => ['programming','java'],      'price' => 1999,  'stock' => 200,'rating' => 4.7, 'sku' => 'BK-CLEANCODE'],
            ['name' => 'Designing Data-Intensive Apps',  'description' => 'Definitive guide to reliable, scalable, maintainable systems.',     'category' => 'Books',       'brand' => "O'Reilly",  'tags' => ['databases','architecture'],   'price' => 2999,  'stock' => 150,'rating' => 4.9, 'sku' => 'BK-DDIA'],
            ['name' => 'Garmin Forerunner 265',          'description' => 'AMOLED display, advanced running dynamics, 13-day battery.',        'category' => 'Sports',      'brand' => 'Garmin',    'tags' => ['smartwatch','gps','running'], 'price' => 42999, 'stock' => 35, 'rating' => 4.7, 'sku' => 'GRM-FR265'],
            ['name' => 'Nike Air Zoom Pegasus 41',       'description' => 'Versatile daily trainer with ReactX foam cushioning.',              'category' => 'Sports',      'brand' => 'Nike',      'tags' => ['shoes','running'],            'price' => 11999, 'stock' => 120,'rating' => 4.5, 'sku' => 'NKE-PEG41'],
            ['name' => 'PlayStation 5 Slim',             'description' => 'Next-gen gaming with ultra-high-speed SSD and haptic feedback.',    'category' => 'Gaming',      'brand' => 'Sony',      'tags' => ['console','ps5'],              'price' => 54990, 'stock' => 30, 'rating' => 4.9, 'sku' => 'SNY-PS5SLIM'],
            ['name' => 'Xbox Series X',                  'description' => '12 teraflops, 120fps gaming, 1TB NVMe SSD.',                        'category' => 'Gaming',      'brand' => 'Microsoft', 'tags' => ['console','xbox'],             'price' => 49999, 'stock' => 25, 'rating' => 4.8, 'sku' => 'MSF-XBSX'],
            ['name' => 'Herman Miller Aeron Chair',      'description' => 'Ergonomic office chair with PostureFit SL back support.',           'category' => 'Office',      'brand' => 'Herman Miller','tags' => ['chair','ergonomic'],       'price' => 129999,'stock' => 8,  'rating' => 4.9, 'sku' => 'HM-AERON'],
            ['name' => 'Sony A7C II Mirrorless Camera',  'description' => '33MP, 4K 60p video, AI-powered subject recognition AF.',           'category' => 'Cameras',     'brand' => 'Sony',      'tags' => ['camera','mirrorless'],        'price' => 219999,'stock' => 10, 'rating' => 4.8, 'sku' => 'SNY-A7C2'],
            ['name' => 'GoPro Hero 12 Black',            'description' => '5.3K 60fps, HyperSmooth 6.0, waterproof to 10m.',                  'category' => 'Cameras',     'brand' => 'GoPro',     'tags' => ['camera','action'],            'price' => 39999, 'stock' => 40, 'rating' => 4.6, 'sku' => 'GPR-H12BLK'],
            ['name' => 'Keychron K2 Mechanical Keyboard','description' => 'Compact 75% layout, hot-swappable switches, RGB backlight.',       'category' => 'Electronics', 'brand' => 'Keychron',  'tags' => ['keyboard','mechanical'],      'price' => 6999,  'stock' => 65, 'rating' => 4.7, 'sku' => 'KCH-K2RGB'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✓ Seeded ' . count($products) . ' products.');
        $this->command->warn('Run: php artisan es:sync-products');
    }
}