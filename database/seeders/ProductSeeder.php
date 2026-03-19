<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::query()->delete();

        $phone = Category::where('name', 'Điện thoại')->first();
        $laptop = Category::where('name', 'Laptop')->first();
        $accessory = Category::where('name', 'Phụ kiện')->first();

        if ($phone) {
            Product::create([
                'name' => 'iPhone 13',
                'price' => 15000000,
                'description' => 'Máy đẹp, pin tốt.',
                'category_id' => $phone->id,
            ]);

            Product::create([
                'name' => 'Samsung A54',
                'price' => 8500000,
                'description' => 'Màn hình đẹp, chụp ảnh ổn.',
                'category_id' => $phone->id,
            ]);
        }

        if ($laptop) {
            Product::create([
                'name' => 'Dell Inspiron',
                'price' => 12500000,
                'description' => 'Phù hợp học tập và văn phòng.',
                'category_id' => $laptop->id,
            ]);
        }

        if ($accessory) {
            Product::create([
                'name' => 'Tai nghe Bluetooth',
                'price' => 450000,
                'description' => 'Nghe ổn, gọn nhẹ.',
                'category_id' => $accessory->id,
            ]);
        }
    }
}
