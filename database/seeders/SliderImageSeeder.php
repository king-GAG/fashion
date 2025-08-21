<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SliderImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class SliderImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample slider images
        $sliderImages = [
            [
                'image_path' => 'slider/sample1.jpg',
                'title' => 'Fashion Collection 2024',
                'description' => 'Discover our latest fashion trends',
                'order' => 1,
                'active' => true,
            ],
            [
                'image_path' => 'slider/sample2.jpg',
                'title' => 'Summer Sale',
                'description' => 'Up to 50% off on selected items',
                'order' => 2,
                'active' => true,
            ],
            [
                'image_path' => 'slider/sample3.jpg',
                'title' => 'New Arrivals',
                'description' => 'Check out our newest fashion pieces',
                'order' => 3,
                'active' => true,
            ],
        ];

        foreach ($sliderImages as $imageData) {
            SliderImage::create($imageData);
        }
    }
}