@extends('admin.layouts.app')

@section('title', 'Edit Slider Image')

@section('page-title', 'Edit Slider Image')

@section('top-bar-actions')
    <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">
        Back to Slider Images
    </a>
@endsection

@section('content')
    <div class="content-card">
        <form action="{{ route('admin.slider.update', $sliderImage) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $sliderImage->title) }}" required>
                @error('title')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $sliderImage->description) }}</textarea>
                @error('description')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="image">Slider Image</label>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="flex: 1;">
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">Recommended size: 1200x400px. Max file size: 2MB.</div>
                        @error('image')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="width: 200px; height: 100px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; overflow: hidden;" id="image-preview-container">
                        @if($sliderImage->image_path)
                            <img id="image-preview" src="{{ asset('storage/' . $sliderImage->image_path) }}" alt="Image Preview" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <span id="image-preview-placeholder" style="display: none;">Preview</span>
                        @else
                            <span id="image-preview-placeholder">Preview</span>
                            <img id="image-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; max-height: 100%; object-fit: contain;">
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="sort_order">Display Order</label>
                <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $sliderImage->sort_order) }}" min="0">
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Slides with lower order values will be displayed first.</div>
                @error('sort_order')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <div style="display: flex; align-items: center;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $sliderImage->is_active) ? 'checked' : '' }} style="margin-right: 10px;">
                    <label for="is_active" style="margin-bottom: 0;">Active</label>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Inactive slides will not be displayed on the website.</div>
                @error('is_active')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Update Slider Image</button>
                <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('image-preview-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            @if(!$sliderImage->image_path)
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            @endif
        }
    }
</script>
@endsection