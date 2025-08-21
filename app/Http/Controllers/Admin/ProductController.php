<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::with('subcategories')->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if multiple images are being uploaded
        if ($request->hasFile('images')) {
            return $this->storeWithMultipleImages($request);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'featured' => 'boolean',
            'tags' => 'nullable|string'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $tags = $request->tags ? explode(',', $request->tags) : [];

        // Get category and subcategory names for backward compatibility
        $category = Category::find($request->category);
        $subcategory = $request->sub_category ? Subcategory::find($request->sub_category) : null;

        $product = Product::create([
            'name' => $request->name,
            'category' => $category->name,
            'sub_category' => $subcategory ? $subcategory->name : null,
            'category_id' => $request->category,
            'subcategory_id' => $request->sub_category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'featured' => $request->boolean('featured'),
            'tags' => $tags
        ]);

        // If single image was uploaded, also create a ProductImage record
        if ($imagePath) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'alt_text' => $request->name,
                'sort_order' => 0,
                'is_primary' => true
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Product created successfully!');
    }

    /**
     * Store a product with multiple images.
     */
    private function storeWithMultipleImages(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'featured' => 'boolean',
            'tags' => 'nullable|string',
            'alt_texts' => 'nullable|array',
            'alt_texts.*' => 'nullable|string|max:255'
        ]);

        $tags = $request->tags ? explode(',', $request->tags) : [];
        
        // Get category and subcategory names for backward compatibility
        $category = Category::find($request->category);
        $subcategory = $request->sub_category ? Subcategory::find($request->sub_category) : null;
        
        // Create the product first
        $product = Product::create([
            'name' => $request->name,
            'category' => $category->name,
            'sub_category' => $subcategory ? $subcategory->name : null,
            'category_id' => $request->category,
            'subcategory_id' => $request->sub_category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => null, // Will be set to primary image later
            'featured' => $request->boolean('featured'),
            'tags' => $tags
        ]);

        // Store multiple images
        $images = $request->file('images');
        $altTexts = $request->alt_texts ?? [];
        $primaryImagePath = null;
        
        foreach ($images as $index => $image) {
            $imagePath = $image->store('products', 'public');
            $isPrimary = $index === 0; // First image is primary
            
            if ($isPrimary) {
                $primaryImagePath = $imagePath;
            }
            
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'alt_text' => $altTexts[$index] ?? $request->name,
                'sort_order' => $index,
                'is_primary' => $isPrimary
            ]);
        }
        
        // Update product with primary image path
        if ($primaryImagePath) {
            $product->update(['image' => $primaryImagePath]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Product with multiple images created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::with('subcategories')->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Check if multiple images are being uploaded
        if ($request->hasFile('images')) {
            return $this->updateWithMultipleImages($request, $product);
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'featured' => 'boolean',
            'tags' => 'nullable|string'
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            
            // Update or create ProductImage record for single image
            $productImage = $product->images()->where('is_primary', true)->first();
            if ($productImage) {
                // Delete old image file
                if ($productImage->image_path) {
                    Storage::disk('public')->delete($productImage->image_path);
                }
                $productImage->update([
                    'image_path' => $imagePath,
                    'alt_text' => $request->name
                ]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'alt_text' => $request->name,
                    'sort_order' => 0,
                    'is_primary' => true
                ]);
            }
        }

        $tags = $request->tags ? explode(',', $request->tags) : [];

        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'sub_category' => $request->sub_category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'featured' => $request->boolean('featured'),
            'tags' => $tags
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }
    
    /**
     * Update a product with multiple images.
     */
    private function updateWithMultipleImages(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'featured' => 'boolean',
            'tags' => 'nullable|string',
            'alt_texts' => 'nullable|array',
            'alt_texts.*' => 'nullable|string|max:255',
            'replace_images' => 'boolean'
        ]);

        $tags = $request->tags ? explode(',', $request->tags) : [];
        
        // Update product basic info
        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'sub_category' => $request->sub_category,
            'price' => $request->price,
            'description' => $request->description,
            'featured' => $request->boolean('featured'),
            'tags' => $tags
        ]);

        // Handle image replacement
        if ($request->boolean('replace_images')) {
            // Delete all existing images
            foreach ($product->images as $productImage) {
                if ($productImage->image_path) {
                    Storage::disk('public')->delete($productImage->image_path);
                }
            }
            $product->images()->delete();
            
            // Delete old main image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
        }

        // Store new images
        $images = $request->file('images');
        $altTexts = $request->alt_texts ?? [];
        $primaryImagePath = null;
        $existingImagesCount = $product->images()->count();
        
        foreach ($images as $index => $image) {
            $imagePath = $image->store('products', 'public');
            $isPrimary = ($existingImagesCount === 0 && $index === 0); // First image is primary if no existing images
            
            if ($isPrimary) {
                $primaryImagePath = $imagePath;
            }
            
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'alt_text' => $altTexts[$index] ?? $request->name,
                'sort_order' => $existingImagesCount + $index,
                'is_primary' => $isPrimary
            ]);
        }
        
        // Update product with primary image path if this is the first set of images
        if ($primaryImagePath) {
            $product->update(['image' => $primaryImagePath]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product with multiple images updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete main image file
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        // Delete all product images
        foreach ($product->images as $productImage) {
            if ($productImage->image_path) {
                Storage::disk('public')->delete($productImage->image_path);
            }
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
