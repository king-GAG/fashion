<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SliderImage;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Subcategory;

class FashionController extends Controller
{
    public function index()
    {
        // Default tampilkan produk New Item (72 jam terakhir) dengan eager loading
        $products = Product::with(['images' => function($query) {
                $query->orderBy('sort_order');
            }, 'category', 'subcategory'])
            ->where('created_at', '>=', now()->subHours(72))
            ->latest()
            ->get();
            
        $categories = Category::getActiveCategories();
        $sliderImages = SliderImage::where('active', true)->orderBy('order')->get();
        
        $settings = [
            'footer_text' => Setting::get('footer_text', 'Temukan gaya terbaik Anda dengan koleksi fashion terkini. Kami menyediakan berbagai pilihan pakaian berkualitas untuk semua kebutuhan fashion Anda.'),
            'header_text' => Setting::get('header_text', 'Fashion E-Catalog'),
            'theme_color' => Setting::get('theme_color', '#007bff'),
            'contact_phone' => Setting::get('contact_phone', '+62 123 456 789'),
            'contact_email' => Setting::get('contact_email', 'info@fashioncatalog.com'),
            'contact_address' => Setting::get('contact_address', 'Jl. Fashion Street No. 123, Jakarta'),
        ];
        
        return view('fashion', compact('products', 'categories', 'sliderImages', 'settings'));
    }

    public function show(Product $product)
    {
        // Load relationships with optimized queries
        $product->load([
            'images' => function($query) {
                $query->orderBy('sort_order');
            },
            'category:id,name,slug',
            'subcategory:id,name,slug,category_id'
        ]);
        
        return response()->json($product);
    }

    public function getSubcategories($categoryId)
    {
        $subcategories = Subcategory::getActiveSubcategoriesForCategory($categoryId);
        return response()->json($subcategories);
    }

    public function filterProducts(Request $request)
    {
        $categoryId = $request->get('category_id');
        $subcategoryId = $request->get('subcategory_id');
        
        // Start with optimized base query with eager loading
        $query = Product::with([
            'images' => function($query) {
                $query->orderBy('sort_order')->limit(5); // Limit images for performance
            },
            'category:id,name,slug',
            'subcategory:id,name,slug,category_id'
        ]);
        
        if ($categoryId === 'new') {
            // Filter produk yang diupload dalam 72 jam terakhir (3 hari)
            $query->where('created_at', '>=', now()->subHours(72));
        } elseif ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }
        
        if ($subcategoryId) {
            $query->where('subcategory_id', $subcategoryId);
        }
        
        // Add index hints for better performance
        $products = $query->latest('created_at')->get();
        
        return response()->json($products);
    }

    public function filterByCategory($categoryName)
    {
        // Get category by name with caching
        $category = Category::where('name', $categoryName)
            ->select('id', 'name', 'slug')
            ->first();
        
        if (!$category) {
            return response()->json(['error' => 'Category not found'], 404);
        }
        
        // Get products by category_id with optimized eager loading
        $products = Product::where('category_id', $category->id)
            ->with([
                'images' => function($query) {
                    $query->orderBy('sort_order')->limit(3); // Limit for performance
                },
                'category:id,name,slug',
                'subcategory:id,name,slug,category_id'
            ])
            ->latest('created_at')
            ->get();
        
        // Get subcategories for this category with minimal fields
        $subcategories = Subcategory::where('category_id', $category->id)
            ->where('is_active', true)
            ->select('id', 'name', 'slug', 'category_id')
            ->orderBy('sort_order')
            ->get();
        
        return response()->json([
            'products' => $products,
            'subcategories' => $subcategories
        ]);
    }

    public function filterBySubcategory($subcategoryName)
    {
        // Get subcategory by name with minimal fields
        $subcategory = Subcategory::where('name', $subcategoryName)
            ->select('id', 'name', 'slug', 'category_id')
            ->first();
        
        if (!$subcategory) {
            return response()->json(['error' => 'Subcategory not found'], 404);
        }
        
        // Get products by subcategory_id with optimized eager loading
        $products = Product::where('subcategory_id', $subcategory->id)
            ->with([
                'images' => function($query) {
                    $query->orderBy('sort_order')->limit(3); // Limit for performance
                },
                'category:id,name,slug',
                'subcategory:id,name,slug,category_id'
            ])
            ->latest('created_at')
            ->get();
        
        return response()->json([
            'products' => $products
        ]);
    }
}
