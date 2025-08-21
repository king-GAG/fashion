@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('page-title', 'Edit Product')

@section('top-bar-actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
@endsection

@section('content')
<div class="content-card">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #ffffff;
            color: #2c3e50;
        }
        
        .navbar {
            background: #ffffff;
            color: #2c3e50;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid #e9ecef;
        }
        
        .navbar h1 {
            font-size: 1.5rem;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .navbar-right a {
            color: #2c3e50;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .navbar-right a:hover {
            background: #f8f9fa;
            color: #5D4037;
        }
        
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .header h2 {
            color: #2c3e50;
            font-size: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #5D4037;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }
        
        .btn:hover {
            background: #4E342E;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }
        
        .btn-secondary {
            background: #6c757d;
            border: 1px solid #e9ecef;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8B4513;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group.checkbox {
            display: flex;
            align-items: center;
        }
        
        .form-group.checkbox input {
            width: auto;
            margin-right: 0.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #c33;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-input-display {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border: 2px dashed #e1e5e9;
            border-radius: 5px;
            background: #f8f9fa;
            transition: border-color 0.3s;
            cursor: pointer;
        }
        
        .file-input-display:hover {
            border-color: #8B4513;
        }
        
        .file-input-display.has-file {
            border-style: solid;
            border-color: #28a745;
            background: #d4edda;
        }
        
        .current-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .image-section {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
        }
        
        .image-section > div {
            flex: 1;
        }
        
        /* Multiple Image Preview Styles */
        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid #e1e5e9;
            border-radius: 5px;
            background: #f8f9fa;
        }
        
        .image-preview-item {
            position: relative;
            display: inline-block;
        }
        
        .image-preview-item .preview-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin: 0;
        }
        
        .remove-image {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            line-height: 1;
        }
        
        .remove-image:hover {
            background: #c82333;
        }
        
        .alt-text-input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #e1e5e9;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .alt-text-input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 2px rgba(139, 69, 19, 0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Fashion E-Catalog Admin</h1>
        <div class="navbar-right">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}">Products</a>
            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #2c3e50; cursor: pointer; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.background='#f8f9fa'; this.style.color='#5D4037'" onmouseout="this.style.background='none'; this.style.color='#2c3e50'">Logout</button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        <div class="header">
            <h2>Edit Product</h2>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Back to Products</a>
        </div>
        
        @if ($errors->any())
            <div class="error-message">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="form-container">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category', $product->category) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="sub_category">Sub Category</label>
                        <select id="sub_category" name="sub_category">
                            <option value="">Select Sub Category</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (Rp) *</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required placeholder="Describe the product features, materials, sizing, etc.">{{ old('description', $product->description) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label>Product Images</label>
                    
                    <!-- Current Images Display -->
                    @if($product->images && $product->images->count() > 0)
                    <div class="current-images-section" style="margin-bottom: 1rem;">
                        <p style="margin-bottom: 0.5rem; font-weight: 500;">Current Images:</p>
                        <div class="current-images-grid" style="display: flex; flex-wrap: wrap; gap: 1rem; padding: 1rem; border: 1px solid #e1e5e9; border-radius: 5px; background: #f8f9fa;">
                            @foreach($product->images->sortBy('sort_order') as $productImage)
                            <div class="current-image-item" style="position: relative; text-align: center;">
                                <img src="{{ asset('storage/' . $productImage->image_path) }}" alt="{{ $productImage->alt_text }}" style="max-width: 120px; max-height: 120px; border-radius: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                @if($productImage->is_primary)
                                <span style="position: absolute; top: -5px; left: -5px; background: #28a745; color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px; font-weight: bold;">PRIMARY</span>
                                @endif
                                <div style="margin-top: 0.25rem; font-size: 0.8rem; color: #666;">{{ $productImage->alt_text }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @elseif($product->image)
                    <div class="current-images-section" style="margin-bottom: 1rem;">
                        <p style="margin-bottom: 0.5rem; font-weight: 500;">Current Image:</p>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width: 200px; max-height: 200px; border-radius: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    </div>
                    @endif
                    
                    <!-- Upload Options -->
                    <div class="upload-options" style="margin-bottom: 1rem;">
                        <label style="display: flex; align-items: center; margin-bottom: 0.5rem;">
                            <input type="radio" name="upload_type" value="single" checked style="margin-right: 0.5rem;"> Single Image Upload
                        </label>
                        <label style="display: flex; align-items: center;">
                            <input type="radio" name="upload_type" value="multiple" style="margin-right: 0.5rem;"> Multiple Images Upload
                        </label>
                    </div>
                    
                    <!-- Single Image Upload -->
                    <div id="singleImageUpload" class="upload-section">
                        <div class="file-input-wrapper">
                            <input type="file" id="image" name="image" class="file-input" accept="image/*">
                            <div class="file-input-display" id="fileDisplay">
                                <span>📷 Click to change product image (JPG, PNG, GIF - Max 2MB)</span>
                            </div>
                        </div>
                        <img id="imagePreview" class="preview-image" style="display: none;">
                    </div>
                    
                    <!-- Multiple Images Upload -->
                    <div id="multipleImageUpload" class="upload-section" style="display: none;">
                        <div class="file-input-wrapper">
                            <input type="file" id="images" name="images[]" class="file-input" accept="image/*" multiple>
                            <div class="file-input-display" id="multipleFileDisplay">
                                <span>📷 Click to select multiple product images (JPG, PNG, GIF - Max 2MB each)</span>
                            </div>
                        </div>
                        <div id="multipleImagePreviewContainer" class="image-preview-container" style="display: none; margin-top: 1rem;"></div>
                        
                        <div id="multipleAltTextContainer" style="margin-top: 1rem; display: none;">
                            <label>Image Alt Texts (Optional):</label>
                            <div id="multipleAltTextInputs"></div>
                        </div>
                        
                        <div style="margin-top: 1rem;">
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" name="replace_images" value="1" style="margin-right: 0.5rem;"> Replace all existing images
                            </label>
                            <small style="color: #666; margin-left: 1.2rem;">Check this to replace all current images, otherwise new images will be added</small>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="tags">Tags</label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags', $product->tags ? implode(', ', $product->tags) : '') }}" placeholder="e.g., trendy, casual, formal (separate with commas)">
                </div>
                
                <div class="form-group checkbox">
                    <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}>
                    <label for="featured">Featured Product</label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">Update Product</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Current values
        const currentCategory = '{{ $product->category }}';
        const currentSubCategory = '{{ $product->sub_category }}';

        // Function to populate sub categories
        function populateSubCategories(categoryId, selectedValue = '') {
            const subCategorySelect = document.getElementById('sub_category');
            
            // Clear existing options
            subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
            
            // Fetch subcategories via AJAX
            if (categoryId) {
                fetch(`/admin/categories/${categoryId}/subcategories`)
                    .then(response => response.json())
                    .then(subcategories => {
                        subcategories.forEach(subCat => {
                            const option = document.createElement('option');
                            option.value = subCat.id;
                            option.textContent = subCat.name;
                            if (subCat.id == selectedValue) {
                                option.selected = true;
                            }
                            subCategorySelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching subcategories:', error);
                    });
            }
        }

        // Initialize sub categories on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (currentCategory) {
                populateSubCategories(currentCategory, currentSubCategory);
            }
        });

        // Category change handler
        document.getElementById('category').addEventListener('change', function() {
            populateSubCategories(this.value);
        });

        // Upload type toggle handling
        const uploadTypeRadios = document.querySelectorAll('input[name="upload_type"]');
        const singleImageUpload = document.getElementById('singleImageUpload');
        const multipleImageUpload = document.getElementById('multipleImageUpload');
        
        uploadTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'single') {
                    singleImageUpload.style.display = 'block';
                    multipleImageUpload.style.display = 'none';
                } else {
                    singleImageUpload.style.display = 'none';
                    multipleImageUpload.style.display = 'block';
                }
            });
        });
        
        // Single file input handling
        const fileInput = document.getElementById('image');
        const fileDisplay = document.getElementById('fileDisplay');
        const imagePreview = document.getElementById('imagePreview');
        
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                fileDisplay.classList.add('has-file');
                fileDisplay.innerHTML = `<span>✅ ${file.name} selected</span>`;
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                fileDisplay.classList.remove('has-file');
                fileDisplay.innerHTML = '<span>📷 Click to change product image (JPG, PNG, GIF - Max 2MB)</span>';
                imagePreview.style.display = 'none';
            }
        });
        
        // Multiple images handling
        const multipleFileInput = document.getElementById('images');
        const multipleFileDisplay = document.getElementById('multipleFileDisplay');
        const multiplePreviewContainer = document.getElementById('multipleImagePreviewContainer');
        const multipleAltTextContainer = document.getElementById('multipleAltTextContainer');
        const multipleAltTextInputs = document.getElementById('multipleAltTextInputs');
        let selectedFiles = [];
        
        multipleFileInput.addEventListener('change', function(e) {
            selectedFiles = Array.from(e.target.files);
            updateMultipleImagePreviews();
        });
        
        function updateMultipleImagePreviews() {
            if (selectedFiles.length === 0) {
                multipleFileDisplay.classList.remove('has-file');
                multipleFileDisplay.innerHTML = '<span>📷 Click to select multiple product images (JPG, PNG, GIF - Max 2MB each)</span>';
                multiplePreviewContainer.style.display = 'none';
                multipleAltTextContainer.style.display = 'none';
                return;
            }
            
            multipleFileDisplay.classList.add('has-file');
            multipleFileDisplay.innerHTML = `<span>✅ ${selectedFiles.length} image(s) selected</span>`;
            
            // Show previews
            multiplePreviewContainer.innerHTML = '';
            multipleAltTextInputs.innerHTML = '';
            
            selectedFiles.forEach((file, index) => {
                // Create preview item
                const previewItem = document.createElement('div');
                previewItem.className = 'image-preview-item';
                previewItem.innerHTML = `
                    <img src="" alt="Preview ${index + 1}" class="preview-image">
                    <button type="button" class="remove-image" onclick="removeImage(${index})">&times;</button>
                `;
                
                // Load image preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewItem.querySelector('img').src = e.target.result;
                };
                reader.readAsDataURL(file);
                
                multiplePreviewContainer.appendChild(previewItem);
                
                // Create alt text input
                const altTextDiv = document.createElement('div');
                altTextDiv.innerHTML = `
                    <input type="text" name="alt_texts[]" class="alt-text-input" placeholder="Alt text for image ${index + 1} (optional)">
                `;
                multipleAltTextInputs.appendChild(altTextDiv);
            });
            
            multiplePreviewContainer.style.display = 'flex';
            multipleAltTextContainer.style.display = 'block';
        }
        
        function removeImage(index) {
            selectedFiles.splice(index, 1);
            
            // Update file input
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            multipleFileInput.files = dt.files;
            
            updateMultipleImagePreviews();
        }
    </script>
</div>
@endsection