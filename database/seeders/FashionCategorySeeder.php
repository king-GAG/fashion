<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;

class FashionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fashion categories
        $fashionCategories = [
            [
                'name' => 'Fashion Pria',
                'description' => 'Koleksi fashion untuk pria',
                'icon' => '👔',
                'sort_order' => 3,
                'is_active' => true,
                'subcategories' => [
                    ['name' => 'Kemeja', 'description' => 'Kemeja pria berbagai model'],
                    ['name' => 'Kaos', 'description' => 'Kaos casual dan formal'],
                    ['name' => 'Celana Panjang', 'description' => 'Celana panjang pria'],
                    ['name' => 'Celana Pendek', 'description' => 'Celana pendek dan shorts'],
                    ['name' => 'Jaket', 'description' => 'Jaket dan outerwear pria'],
                    ['name' => 'Jas', 'description' => 'Jas formal dan semi formal']
                ]
            ],
            [
                'name' => 'Fashion Wanita',
                'description' => 'Koleksi fashion untuk wanita',
                'icon' => '👗',
                'sort_order' => 4,
                'is_active' => true,
                'subcategories' => [
                    ['name' => 'Blouse', 'description' => 'Blouse dan atasan wanita'],
                    ['name' => 'Dress', 'description' => 'Dress berbagai model'],
                    ['name' => 'Rok', 'description' => 'Rok mini, midi, dan maxi'],
                    ['name' => 'Celana', 'description' => 'Celana wanita berbagai model'],
                    ['name' => 'Cardigan', 'description' => 'Cardigan dan sweater'],
                    ['name' => 'Blazer', 'description' => 'Blazer formal dan casual']
                ]
            ],
            [
                'name' => 'Fashion Anak',
                'description' => 'Koleksi fashion untuk anak-anak',
                'icon' => '👶',
                'sort_order' => 5,
                'is_active' => true,
                'subcategories' => [
                    ['name' => 'Kaos Anak', 'description' => 'Kaos untuk anak-anak'],
                    ['name' => 'Dress Anak', 'description' => 'Dress untuk anak perempuan'],
                    ['name' => 'Celana Anak', 'description' => 'Celana untuk anak-anak'],
                    ['name' => 'Jaket Anak', 'description' => 'Jaket dan outerwear anak'],
                    ['name' => 'Seragam', 'description' => 'Seragam sekolah dan formal']
                ]
            ],
            [
                'name' => 'Aksesoris',
                'description' => 'Aksesoris fashion',
                'icon' => '💎',
                'sort_order' => 6,
                'is_active' => true,
                'subcategories' => [
                    ['name' => 'Tas', 'description' => 'Tas berbagai model'],
                    ['name' => 'Sepatu', 'description' => 'Sepatu pria dan wanita'],
                    ['name' => 'Topi', 'description' => 'Topi dan headwear'],
                    ['name' => 'Jam Tangan', 'description' => 'Jam tangan fashion'],
                    ['name' => 'Kalung', 'description' => 'Kalung dan perhiasan leher'],
                    ['name' => 'Gelang', 'description' => 'Gelang dan aksesoris tangan']
                ]
            ]
        ];

        foreach ($fashionCategories as $categoryData) {
            $subcategoriesData = $categoryData['subcategories'];
            unset($categoryData['subcategories']);
            
            $category = Category::firstOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );
            
            foreach ($subcategoriesData as $index => $subcategoryData) {
                Subcategory::firstOrCreate(
                    [
                        'name' => $subcategoryData['name'],
                        'category_id' => $category->id
                    ],
                    [
                        'description' => $subcategoryData['description'],
                        'category_id' => $category->id,
                        'sort_order' => $index + 1,
                        'is_active' => true
                    ]
                );
            }
        }
    }
}