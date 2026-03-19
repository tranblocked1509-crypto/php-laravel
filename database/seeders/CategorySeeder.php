<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::query()->delete();

        Category::create(['name' => 'Điện thoại', 'description' => 'Các sản phẩm điện thoại']);
        Category::create(['name' => 'Laptop', 'description' => 'Các sản phẩm laptop']);
        Category::create(['name' => 'Phụ kiện', 'description' => 'Tai nghe, sạc, cáp,...']);
    }
}
