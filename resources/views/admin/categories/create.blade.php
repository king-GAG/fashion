@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('page-title', 'Create New Category')

@section('top-bar-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
@endsection

@section('content')
    <div class="content-card">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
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
                        <span id="icon-preview-placeholder">Preview</span>
                        <img id="icon-preview" src="#" alt="Icon Preview" style="display: none; max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="sort_order">Display Order</label>
                <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Categories with lower order values will be displayed first.</div>
                @error('sort_order')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <div style="display: flex; align-items: center;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="margin-right: 10px;">
                    <label for="is_active" style="margin-bottom: 0;">Active</label>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Inactive categories will not be displayed on the website.</div>
                @error('is_active')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Subcategories Section -->
            <div class="form-group" style="margin-top: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <label style="margin-bottom: 0; font-weight: 600;">Subcategories</label>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSubcategory()">+ Add Subcategory</button>
                </div>
                <div class="text-muted mb-3" style="font-size: 0.8rem;">Add subcategories for this category. You can add them now or later.</div>
                
                <div id="subcategories-container">
                    <!-- Subcategories will be added here dynamically -->
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Create Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    let subcategoryIndex = 0;
    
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
            preview.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }
    
    function addSubcategory() {
        const container = document.getElementById('subcategories-container');
        const subcategoryHtml = `
            <div class="subcategory-item" id="subcategory-${subcategoryIndex}" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 15px; background-color: #f9f9f9;">
                <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 10px;">
                    <h6 style="margin: 0; color: #333;">Subcategory ${subcategoryIndex + 1}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeSubcategory(${subcategoryIndex})" style="margin-left: auto;">Remove</button>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="subcategories[${subcategoryIndex}][name]">Subcategory Name</label>
                            <input type="text" class="form-control" name="subcategories[${subcategoryIndex}][name]" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="subcategories[${subcategoryIndex}][sort_order]">Display Order</label>
                            <input type="number" class="form-control" name="subcategories[${subcategoryIndex}][sort_order]" value="0" min="0">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="subcategories[${subcategoryIndex}][description]">Description</label>
                    <textarea class="form-control" name="subcategories[${subcategoryIndex}][description]" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <div style="display: flex; align-items: center;">
                        <input type="checkbox" name="subcategories[${subcategoryIndex}][is_active]" value="1" checked style="margin-right: 10px;">
                        <label style="margin-bottom: 0;">Active</label>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', subcategoryHtml);
        subcategoryIndex++;
    }
    
    function removeSubcategory(index) {
        const element = document.getElementById(`subcategory-${index}`);
        if (element) {
            element.remove();
        }
    }
</script>
@endsection