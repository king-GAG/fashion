<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Semua Produk',
                'description' => 'Tampilkan semua produk yang tersedia',
                'icon' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'New Items',
                'description' => 'Produk-produk terbaru',
                'icon' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}