<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SliderImage;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliderImages = SliderImage::orderBy('order')->get();
        return view('admin.slider.index', compact('sliderImages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Show the form for bulk uploading slider images.
     */
    public function bulkUpload()
    {
        return view('admin.slider.bulk-upload');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if multiple images are being uploaded
        if ($request->hasFile('images')) {
            return $this->storeMultiple($request);
        }

        // Check maximum slider images limit (3 active images)
        $activeSliderCount = SliderImage::where('active', true)->count();
        if ($activeSliderCount >= 3 && $request->has('active')) {
            return redirect()->back()
                ->withErrors(['active' => 'Maximum 3 active slider images allowed.'])
                ->withInput();
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        // Store the image
        $imagePath = $request->file('image')->store('slider', 'public');
        
        // Create the slider image record
        SliderImage::create([
            'image_path' => $imagePath,
            'title' => $request->title,
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'active' => $request->has('active'),
        ]);

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slider image added successfully!');
    }

    /**
     * Store multiple slider images at once.
     */
    public function storeMultiple(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'titles' => 'nullable|array',
            'titles.*' => 'nullable|string|max:255',
            'descriptions' => 'nullable|array',
            'descriptions.*' => 'nullable|string',
        ]);

        // Check maximum slider images limit (3 active images total)
        $activeSliderCount = SliderImage::where('active', true)->count();
        $newImagesCount = count($request->file('images'));
        
        if ($activeSliderCount + $newImagesCount > 3) {
            return redirect()->back()
                ->withErrors(['images' => 'Maximum 3 active slider images allowed. You currently have ' . $activeSliderCount . ' active images.'])
                ->withInput();
        }

        $uploadedCount = 0;
        $maxOrder = SliderImage::max('order') ?? 0;

        foreach ($request->file('images') as $index => $image) {
            // Store the image
            $imagePath = $image->store('slider', 'public');
            
            // Create the slider image record
            SliderImage::create([
                'image_path' => $imagePath,
                'title' => $request->titles[$index] ?? 'Slider Image ' . ($index + 1),
                'description' => $request->descriptions[$index] ?? null,
                'order' => $maxOrder + $index + 1,
                'active' => true, // Default to active for bulk uploads
            ]);
            
            $uploadedCount++;
        }

        return redirect()->route('admin.slider.index')
            ->with('success', $uploadedCount . ' slider images uploaded successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sliderImage = SliderImage::findOrFail($id);
        return view('admin.slider.show', compact('sliderImage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sliderImage = SliderImage::findOrFail($id);
        return view('admin.slider.edit', compact('sliderImage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $sliderImage = SliderImage::findOrFail($id);
        
        // Check maximum slider images limit (3 active images)
        $activeSliderCount = SliderImage::where('active', true)->where('id', '!=', $id)->count();
        if ($activeSliderCount >= 3 && $request->has('active') && !$sliderImage->active) {
            return redirect()->back()
                ->withErrors(['active' => 'Maximum 3 active slider images allowed.'])
                ->withInput();
        }
        
        // Update image if a new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image
            if (Storage::disk('public')->exists($sliderImage->image_path)) {
                Storage::disk('public')->delete($sliderImage->image_path);
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('slider', 'public');
            $sliderImage->image_path = $imagePath;
        }
        
        // Update other fields
        $sliderImage->title = $request->title;
        $sliderImage->description = $request->description;
        $sliderImage->order = $request->order ?? 0;
        $sliderImage->active = $request->has('active');
        $sliderImage->save();

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slider image updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sliderImage = SliderImage::findOrFail($id);
        
        // Delete the image file
        if (Storage::disk('public')->exists($sliderImage->image_path)) {
            Storage::disk('public')->delete($sliderImage->image_path);
        }
        
        // Delete the record
        $sliderImage->delete();

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slider image deleted successfully!');
    }
    
    /**
     * Update the order of slider images.
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*' => 'required|integer',
        ]);
        
        foreach ($request->orders as $id => $order) {
            SliderImage::where('id', $id)->update(['order' => $order]);
        }
        
        return response()->json(['success' => true]);
    }
}
