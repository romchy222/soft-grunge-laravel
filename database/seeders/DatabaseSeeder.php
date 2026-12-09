<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@softgrunge.kz'],
            [
                'name' => 'Администратор Soft Grunge',
                'first_name' => 'Админ',
                'password' => Hash::make('SoftGrunge2026!'),
                'role' => 'admin',
                'phone' => '+77770000001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'content@softgrunge.kz'],
            [
                'name' => 'Контент-менеджер',
                'first_name' => 'Контент',
                'password' => Hash::make('Content2026!'),
                'role' => 'content_manager',
            ]
        );

        $topCustomers = [
            ['phone' => '+77771110001', 'first_name' => 'Алексей', 'last_name' => 'Ким', 'bonus_balance' => 4500, 'rating_total_spent' => 185000],
            ['phone' => '+77771110002', 'first_name' => 'Дамир', 'last_name' => 'Сериков', 'bonus_balance' => 3200, 'rating_total_spent' => 142000],
            ['phone' => '+77771110003', 'first_name' => 'Алина', 'last_name' => 'Нурлан', 'bonus_balance' => 2100, 'rating_total_spent' => 98000],
        ];

        foreach ($topCustomers as $c) {
            User::updateOrCreate(
                ['phone' => $c['phone']],
                array_merge($c, ['role' => 'customer', 'name' => $c['first_name'] . ' ' . $c['last_name']])
            );
        }

        $products = [
            [
                'moysklad_id' => 'demo-puffer-utility',
                'article' => 'SG-OUT-001',
                'moysklad_group' => 'Верхняя одежда',
                'original_name' => 'Пуховик Utility Black',
                'display_name' => 'Пуховик Utility',
                'description' => 'Объёмный зимний пуховик с высоким воротом, матовой ветрозащитной тканью и двойной металлической молнией.',
                'materials' => 'Верх: 100% нейлон с влагозащитной пропиткой. Утеплитель: синтетический пух 320 г/м². Подклад: полиэстер.',
                'category' => 'clothes',
                'sub_category' => 'top',
                'price' => 59900,
                'old_price' => null,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/catalog-outerwear.webp', 'card' => '/soft-grunge/catalog-outerwear.webp', 'thumb' => '/soft-grunge/catalog-outerwear.webp', 'alt' => 'Пуховик Utility']],
                'transparent_image' => '/soft-grunge/catalog-outerwear.webp',
                'sizes' => [
                    ['sizeName' => 'S', 'stock' => 3, 'moyskladVariantId' => 'demo-v-1'],
                    ['sizeName' => 'M', 'stock' => 5, 'moyskladVariantId' => 'demo-v-2'],
                    ['sizeName' => 'L', 'stock' => 4, 'moyskladVariantId' => 'demo-v-3'],
                    ['sizeName' => 'XL', 'stock' => 0, 'moyskladVariantId' => 'demo-v-4'],
                ],
                'total_stock' => 12,
            ],
            [
                'moysklad_id' => 'demo-hoodie-washed',
                'article' => 'SG-HD-014',
                'moysklad_group' => 'Худи и свитшоты',
                'original_name' => 'Худи Washed Graphite Zip',
                'display_name' => 'Худи Washed',
                'description' => 'Зип-худи свободного кроя из плотного футера с эффектом кислотной варки и спущенным плечом.',
                'materials' => '80% хлопок, 20% полиэстер. Плотность 460 г/м².',
                'category' => 'clothes',
                'sub_category' => 'top',
                'price' => 19900,
                'old_price' => 24900,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/catalog-hoodies.webp', 'card' => '/soft-grunge/catalog-hoodies.webp', 'thumb' => '/soft-grunge/catalog-hoodies.webp', 'alt' => 'Худи Washed']],
                'transparent_image' => '/soft-grunge/catalog-hoodies.webp',
                'sizes' => [
                    ['sizeName' => 'S', 'stock' => 2, 'moyskladVariantId' => 'demo-v-5'],
                    ['sizeName' => 'M', 'stock' => 4, 'moyskladVariantId' => 'demo-v-6'],
                    ['sizeName' => 'L', 'stock' => 3, 'moyskladVariantId' => 'demo-v-7'],
                ],
                'total_stock' => 9,
            ],
            [
                'moysklad_id' => 'demo-jeans-baggy',
                'article' => 'SG-BT-008',
                'moysklad_group' => 'Брюки и джинсы',
                'original_name' => 'Джинсы Baggy Distressed',
                'display_name' => 'Джинсы Baggy',
                'description' => 'Широкие джинсы baggy-силуэта из плотного чёрно-серого денима с деликатным винтажным выцветанием.',
                'materials' => '100% хлопок (деним 14 oz).',
                'category' => 'clothes',
                'sub_category' => 'bottom',
                'price' => 22900,
                'old_price' => null,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/catalog-pants.webp', 'card' => '/soft-grunge/catalog-pants.webp', 'thumb' => '/soft-grunge/catalog-pants.webp', 'alt' => 'Джинсы Baggy']],
                'transparent_image' => '/soft-grunge/catalog-pants.webp',
                'sizes' => [
                    ['sizeName' => 'S', 'stock' => 3, 'moyskladVariantId' => 'demo-v-8'],
                    ['sizeName' => 'M', 'stock' => 2, 'moyskladVariantId' => 'demo-v-9'],
                    ['sizeName' => 'L', 'stock' => 4, 'moyskladVariantId' => 'demo-v-10'],
                ],
                'total_stock' => 9,
            ],
            [
                'moysklad_id' => 'demo-sneakers-trail',
                'article' => 'SG-SH-021',
                'moysklad_group' => 'Обувь',
                'original_name' => 'Кроссовки Trail Concrete',
                'display_name' => 'Кроссовки Trail',
                'description' => 'Массивные кроссовки с многослойным верхом и агрессивным протектором для города и межсезонья.',
                'materials' => 'Верх: текстильная сетка + экокожа. Подошва: EVA + износостойкая резина.',
                'category' => 'shoes',
                'sub_category' => 'shoes',
                'price' => 39900,
                'old_price' => 46900,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/catalog-footwear.webp', 'card' => '/soft-grunge/catalog-footwear.webp', 'thumb' => '/soft-grunge/catalog-footwear.webp', 'alt' => 'Кроссовки Trail']],
                'transparent_image' => '/soft-grunge/catalog-footwear.webp',
                'sizes' => [
                    ['sizeName' => '40', 'stock' => 2, 'moyskladVariantId' => 'demo-v-11'],
                    ['sizeName' => '41', 'stock' => 3, 'moyskladVariantId' => 'demo-v-12'],
                    ['sizeName' => '42', 'stock' => 4, 'moyskladVariantId' => 'demo-v-13'],
                    ['sizeName' => '43', 'stock' => 1, 'moyskladVariantId' => 'demo-v-14'],
                ],
                'total_stock' => 10,
            ],
            [
                'moysklad_id' => 'demo-beanie-ribbed',
                'article' => 'SG-AC-005',
                'moysklad_group' => 'Аксессуары',
                'original_name' => 'Бини Ribbed Black',
                'display_name' => 'Бини Ribbed',
                'description' => 'Укороченная фактурная шапка бини в крупный рубчик с плотным отворотом.',
                'materials' => '50% шерсть, 50% акрил.',
                'category' => 'accessories',
                'sub_category' => 'accessories',
                'price' => 8900,
                'old_price' => null,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/catalog-headwear.webp', 'card' => '/soft-grunge/catalog-headwear.webp', 'thumb' => '/soft-grunge/catalog-headwear.webp', 'alt' => 'Бини Ribbed']],
                'transparent_image' => '/soft-grunge/catalog-headwear.webp',
                'sizes' => [
                    ['sizeName' => 'One Size', 'stock' => 14, 'moyskladVariantId' => 'demo-v-15'],
                ],
                'total_stock' => 14,
            ],
            [
                'moysklad_id' => 'demo-hoodie-archive',
                'article' => 'SG-HD-019',
                'moysklad_group' => 'Худи и свитшоты',
                'original_name' => 'Худи Archive Heavyweight',
                'display_name' => 'Худи Archive',
                'description' => 'Тяжёлое базовое худи оверсайз-посадки с двойным капюшоном.',
                'materials' => '100% хлопок, плотность 500 г/м².',
                'category' => 'clothes',
                'sub_category' => 'top',
                'price' => 23900,
                'old_price' => null,
                'is_new' => true,
                'images' => [['url' => '/soft-grunge/clothes.webp', 'card' => '/soft-grunge/clothes.webp', 'thumb' => '/soft-grunge/clothes.webp', 'alt' => 'Худи Archive']],
                'transparent_image' => '/soft-grunge/clothes.webp',
                'sizes' => [
                    ['sizeName' => 'M', 'stock' => 3, 'moyskladVariantId' => 'demo-v-16'],
                    ['sizeName' => 'L', 'stock' => 4, 'moyskladVariantId' => 'demo-v-17'],
                ],
                'total_stock' => 7,
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['moysklad_id' => $p['moysklad_id']], $p);
        }

        Banner::updateOrCreate(
            ['title' => 'Шоурум в Семее'],
            [
                'image_url' => '/soft-grunge/store.webp',
                'link' => '/info',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
    }
}
