<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

// Turn off foreign key checks
DB::execute('SET FOREIGN_KEY_CHECKS = 0');
DB::execute('TRUNCATE TABLE order_items');
DB::execute('TRUNCATE TABLE orders');
DB::execute('TRUNCATE TABLE cart_items');
DB::execute('TRUNCATE TABLE reviews');
DB::execute('TRUNCATE TABLE products');
DB::execute('TRUNCATE TABLE categories');
DB::execute('SET FOREIGN_KEY_CHECKS = 1');

// Categories
$cats = [
    ['name' => 'Flagship Cao Cấp', 'slug' => 'flagship-cao-cap', 'id' => 1],
    ['name' => 'Tầm Trung (Mid-range)', 'slug' => 'tam-trung', 'id' => 2],
    ['name' => 'Giá Rẻ (Budget)', 'slug' => 'gia-re', 'id' => 3],
    ['name' => 'Màn Hình Gập (Foldable)', 'slug' => 'foldable', 'id' => 4],
    ['name' => 'Gaming Phone', 'slug' => 'gaming', 'id' => 5],
];
foreach ($cats as $cat) {
    DB::execute('INSERT INTO categories (id, name, slug) VALUES (?, ?, ?)', [$cat['id'], $cat['name'], $cat['slug']]);
}

// Sản phẩm
$products = [
    // --- APPLE ---
    [
        'name' => 'iPhone 15 Pro Max',
        'category_id' => 1,
        'brand' => 'Apple',
        'price' => 34990000,
        'original_price' => 36990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg',
        'images' => [
            'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg',
            'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-black-thumbnew-600x600.jpg'
        ],
        'specs' => [
            'Màn hình' => '6.7" Super Retina XDR OLED', 'Chipset' => 'Apple A17 Pro 6 nhân', 'RAM' => '8GB',
            'Pin' => '4422 mAh', 'Sạc nhanh' => '20W', 'Camera chính' => '48MP'
        ],
        'colors' => [
            ['name' => 'Titan Xanh', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg'],
            ['name' => 'Titan Tự Nhiên', 'price_modifier' => 500000, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-white-thumbnew-600x600.jpg'],
            ['name' => 'Titan Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-black-thumbnew-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '256GB', 'price_modifier' => 0],
            ['name' => '512GB', 'price_modifier' => 6000000],
            ['name' => '1TB', 'price_modifier' => 12000000]
        ]
    ],
    [
        'name' => 'iPhone 15 Plus',
        'category_id' => 1,
        'brand' => 'Apple',
        'price' => 25990000,
        'original_price' => 27990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/303833/iphone-15-plus-pink-thumb-600x600.jpg',
        'images' => [
            'https://cdn.tgdd.vn/Products/Images/42/303833/iphone-15-plus-pink-thumb-600x600.jpg'
        ],
        'specs' => [
            'Màn hình' => '6.7" Super Retina XDR OLED', 'Chipset' => 'Apple A16 Bionic', 'RAM' => '6GB',
            'Pin' => '4383 mAh', 'Camera chính' => '48MP'
        ],
        'colors' => [
            ['name' => 'Hồng', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/303833/iphone-15-plus-pink-thumb-600x600.jpg'],
            ['name' => 'Xanh dương', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/303833/iphone-15-plus-blue-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '128GB', 'price_modifier' => 0],
            ['name' => '256GB', 'price_modifier' => 3000000]
        ]
    ],
    [
        'name' => 'iPhone 14 Pro Max',
        'category_id' => 1,
        'brand' => 'Apple',
        'price' => 29490000,
        'original_price' => 32490000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/289700/iphone-14-pro-max-purple-thumb-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/289700/iphone-14-pro-max-purple-thumb-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.7"', 'Chipset' => 'A16 Bionic', 'RAM' => '6GB', 'Pin' => '4323 mAh' ],
        'colors' => [
            ['name' => 'Tím', 'price_modifier' => 500000, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/289700/iphone-14-pro-max-purple-thumb-600x600.jpg'],
            ['name' => 'Vàng', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/289700/iphone-14-pro-max-gold-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '128GB', 'price_modifier' => 0],
            ['name' => '256GB', 'price_modifier' => 3000000],
            ['name' => '512GB', 'price_modifier' => 7000000]
        ]
    ],
    [
        'name' => 'iPhone 13',
        'category_id' => 2,
        'brand' => 'Apple',
        'price' => 14990000,
        'original_price' => 18990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-blue-thumb-1-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-blue-thumb-1-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.1"', 'Chipset' => 'A15 Bionic', 'RAM' => '4GB', 'Pin' => '3240 mAh' ],
        'colors' => [
            ['name' => 'Xanh Lam', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-blue-thumb-1-600x600.jpg'],
            ['name' => 'Hồng', 'price_modifier' => 100000, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-pink-thumb-600x600.jpg'],
            ['name' => 'Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-midnight-thumb-1-600x600.jpg'],
            ['name' => 'Xanh Lá Xô Thơm', 'price_modifier' => 100000, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/223605/iphone-13-green-thumb-1-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '128GB', 'price_modifier' => 0],
            ['name' => '256GB', 'price_modifier' => 3000000]
        ]
    ],

    // --- SAMSUNG ---
    [
        'name' => 'Samsung Galaxy S24 Ultra',
        'category_id' => 1,
        'brand' => 'Samsung',
        'price' => 33990000,
        'original_price' => 37990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.8" 120Hz', 'Chipset' => 'Snapdragon 8 Gen 3', 'RAM' => '12GB', 'Camera chính' => '200MP', 'Pin' => '5000 mAh' ],
        'colors' => [
            ['name' => 'Xám Titan', 'price_modifier' => 500000, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg'],
            ['name' => 'Đen Titan', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-black-thumbnew-600x600.jpg'],
            ['name' => 'Tím Titan', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-purple-thumbnew-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '256GB', 'price_modifier' => 0],
            ['name' => '512GB', 'price_modifier' => 4500000]
        ]
    ],
    [
        'name' => 'Samsung Galaxy Z Fold5',
        'category_id' => 4,
        'brand' => 'Samsung',
        'price' => 40990000,
        'original_price' => 44990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg'],
        'specs' => [ 'Màn hình' => 'Chính 7.6", Phụ 6.2"', 'Chipset' => 'Snapdragon 8 Gen 2', 'RAM' => '12GB' ],
        'colors' => [
            ['name' => 'Xanh Icy', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg'],
            ['name' => 'Đen Phantom', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-black-thumbnew-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '256GB', 'price_modifier' => 0],
            ['name' => '512GB', 'price_modifier' => 4000000]
        ]
    ],
    [
        'name' => 'Samsung Galaxy A54 5G',
        'category_id' => 2,
        'brand' => 'Samsung',
        'price' => 8490000,
        'original_price' => 10490000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/299033/samsung-galaxy-a54-5g-tim-thumb-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/299033/samsung-galaxy-a54-5g-tim-thumb-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.4" 120Hz', 'Chipset' => 'Exynos 1380', 'RAM' => '8GB', 'Camera chính' => '50MP' ],
        'colors' => [
            ['name' => 'Tím Nhạt', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/299033/samsung-galaxy-a54-5g-tim-thumb-600x600.jpg'],
            ['name' => 'Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/299033/samsung-galaxy-a54-5g-den-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '128GB', 'price_modifier' => 0],
            ['name' => '256GB', 'price_modifier' => 1000000]
        ]
    ],

    // --- XIAOMI ---
    [
        'name' => 'Xiaomi 14 Ultra',
        'category_id' => 1,
        'brand' => 'Xiaomi',
        'price' => 32990000,
        'original_price' => 32990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/322097/xiaomi-14-ultra-black-thumb-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/322097/xiaomi-14-ultra-black-thumb-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.73" AMOLED 120Hz', 'Chipset' => 'Snapdragon 8 Gen 3', 'RAM' => '16GB', 'Camera ch\u00ednh' => '4x 50MP Leica' ],
        'colors' => [
            ['name' => 'Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/322097/xiaomi-14-ultra-black-thumb-600x600.jpg'],
            ['name' => 'Trắng', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/322097/xiaomi-14-ultra-white-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '512GB', 'price_modifier' => 0]
        ]
    ],
    [
        'name' => 'Xiaomi Redmi Note 13',
        'category_id' => 3,
        'brand' => 'Xiaomi',
        'price' => 4590000,
        'original_price' => 4890000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/319808/xiaomi-redmi-note-13-thumbnew-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/319808/xiaomi-redmi-note-13-thumbnew-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.67" AMOLED', 'Chipset' => 'Snapdragon 685', 'RAM' => '6GB', 'Camera ch\u00ednh' => '108MP' ],
        'colors' => [
            ['name' => 'Xanh', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/319808/xiaomi-redmi-note-13-thumbnew-600x600.jpg'],
            ['name' => 'Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/319808/xiaomi-redmi-note-13-den-thumbnew-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '128GB', 'price_modifier' => 0],
            ['name' => '256GB', 'price_modifier' => 600000]
        ]
    ],

    // --- OPPO ---
    [
        'name' => 'OPPO Find N3 Flip',
        'category_id' => 4,
        'brand' => 'Oppo',
        'price' => 22990000,
        'original_price' => 25990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/316027/oppo-find-n3-flip-hong-thumb-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/316027/oppo-find-n3-flip-hong-thumb-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.8" 120Hz', 'Chipset' => 'Dimensity 9200', 'RAM' => '12GB' ],
        'colors' => [
            ['name' => 'Hồng', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/316027/oppo-find-n3-flip-hong-thumb-600x600.jpg'],
            ['name' => 'Đen', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/316027/oppo-find-n3-flip-den-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '256GB', 'price_modifier' => 0]
        ]
    ],
    [
        'name' => 'OPPO Reno11 F 5G',
        'category_id' => 2,
        'brand' => 'Oppo',
        'price' => 8990000,
        'original_price' => 8990000,
        'thumbnail' => 'https://cdn.tgdd.vn/Products/Images/42/323869/oppo-reno11-f-green-thumb-600x600.jpg',
        'images' => ['https://cdn.tgdd.vn/Products/Images/42/323869/oppo-reno11-f-green-thumb-600x600.jpg'],
        'specs' => [ 'Màn hình' => '6.7"', 'Chipset' => 'Dimensity 7050', 'RAM' => '8GB', 'Pin' => '5000 mAh' ],
        'colors' => [
            ['name' => 'Xanh', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/323869/oppo-reno11-f-green-thumb-600x600.jpg'],
            ['name' => 'Tím', 'price_modifier' => 0, 'img_url' => 'https://cdn.tgdd.vn/Products/Images/42/323869/oppo-reno11-f-purple-thumb-600x600.jpg']
        ],
        'storage_options' => [
            ['name' => '256GB', 'price_modifier' => 0]
        ]
    ]
];

$descHTML = "<p>Sản phẩm chính hãng phiên bản chuẩn. Mang lại trải nghiệm tuyệt vời với thiết kế cao cấp, cấu hình vượt trội tương đương với mức giá bán. Bảo hành 12-24 tháng 1 đổi 1 tận nhà toàn quốc.</p>
<ul>
    <li>Màn hình siêu nét sắc sảo trải nghiệm thị giác ấn tượng nhất</li>
    <li>Thiết lập camera đa dạng đa góc chụp cho những bức ảnh hoàn hảo ngày lẫn đêm</li>
    <li>Thời lượng pin được tối ưu cho cả ngày dài tác vụ nặng mà không lo sập nguồn cực đỉnh</li>
    <li>Hệ điều hành Android 14 mới nhất cung cấp nhiều tính năng tuỳ biến linh hoạt nhất.</li>
</ul>";

echo "Đang thêm " . count($products) . " sản phẩm giả lập...\n";

foreach ($products as $p) {
    // Generate slug
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $p['name'])) . '-' . rand(100, 999);
    
    DB::insert(
        "INSERT INTO products (name, slug, category_id, brand, description, price, original_price, stock, rating, sold_count, thumbnail, images, specs, colors, storage_options)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
        [
            $p['name'], $slug, $p['category_id'], $p['brand'], $descHTML,
            $p['price'], $p['original_price'], rand(50, 500), rand(35, 50)/10, rand(10, 5000),
            $p['thumbnail'], json_encode($p['images'], JSON_UNESCAPED_UNICODE),
            json_encode($p['specs'], JSON_UNESCAPED_UNICODE),
            json_encode($p['colors'], JSON_UNESCAPED_UNICODE),
            json_encode($p['storage_options'], JSON_UNESCAPED_UNICODE)
        ]
    );
}

echo "Hoàn thành. Bơm dữ liệu thành công!\n";

