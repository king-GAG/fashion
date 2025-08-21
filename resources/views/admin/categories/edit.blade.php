@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('page-title', 'Edit Category')

@section('top-bar-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
@endsection

@section('content')
    <div class="content-card">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="icon">Category Icon</label>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="flex: 1;">
                        <input type="file" class="form-control" id="icon" name="icon" accept="image/*" onchange="previewImage(this)">
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">Recommended size: 100x100px. Max file size: 2MB.</div>
                        @error('icon')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="width: 100px; height: 100px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; overflow: hidden;" id="icon-preview-container">
                        @if($category->icon)
                            <img id="icon-preview" src="{{ asset('storage/' . $category->icon) }}" alt="Icon Preview" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <span id="icon-preview-placeholder" style="display: none;">Preview</span>
                        @else
                            <span id="icon-preview-placeholder">Preview</span>
                            <img id="icon-preview" src="#" alt="Icon Preview" style="display: none; max-width: 100%; max-height: 100%; object-fit: contain;">
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="sort_order">Display Order</label>
                <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0">
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Categories with lower order values will be displayed first.</div>
                @error('sort_order')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <div style="display: flex; align-items: center;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} style="margin-right: 10px;">
                    <label for="is_active" style="margin-bottom: 0;">Active</label>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Inactive categories will not be displayed on the website.</div>
                @error('is_active')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('icon-preview');
        const placeholder = document.getElementById('icon-preview-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            @if(!$category->icon)
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            @endif
        }
    }
</script>
@endsection