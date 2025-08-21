@extends('admin.layouts.app')

@section('title', 'Add New Product')

@section('page-title', 'Add New Product')

@section('top-bar-actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
@endsection

@section('content')
<div class="content-card">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .page-title {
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
        
        .preview-image {
            max-width: 150px;
            max-height: 150px;
            margin: 0.5rem;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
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
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .image-preview-item .remove-image {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .alt-text-input {
            margin-bottom: 0.5rem;
        }
        
        .alt-text-input label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.25rem;
        }
        
        .alt-text-input input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 2rem;
            border-radius: 8px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .modal-header h3 {
            margin: 0;
            color: #333;
        }
        
        .close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }
        
        .close:hover {
            color: #333;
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
            <h2>Add New Product</h2>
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
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="sub_category">Sub Category</label>
                        <div style="display: flex; gap: 10px; align-items: end;">
                            <select id="sub_category" name="sub_category" style="flex: 1;">
                                <option value="">Select Sub Category</option>
                            </select>
                            <button type="button" id="addSubCategoryBtn" class="btn" style="padding: 0.75rem 1rem; white-space: nowrap;" disabled>
                                + Add New
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (Rp) *</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="1000" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required placeholder="Describe the product features, materials, sizing, etc.">{{ old('description') }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="images">Product Images *</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="images" name="images[]" class="file-input" accept="image/*" multiple required>
                        <div class="file-input-display" id="fileDisplay">
                            <span>📷 Click to select product images (JPG, PNG, GIF - Max 2MB each, multiple files allowed)</span>
                        </div>
                    </div>
                    <div id="imagePreviewContainer" class="image-preview-container" style="display: none; margin-top: 1rem;">
                        <!-- Image previews will be added here -->
                    </div>
                    
                    <!-- Alt text inputs will be added dynamically -->
                    <div id="altTextContainer" style="margin-top: 1rem; display: none;">
                        <label>Image Alt Texts (Optional):</label>
                        <div id="altTextInputs"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="tags">Tags</label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags') }}" placeholder="e.g., trendy, casual, formal (separate with commas)">
                </div>
                
                <div class="form-group checkbox">
                    <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                    <label for="featured">Featured Product</label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">Create Product</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal for adding new subcategory -->
    <div id="subCategoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Subcategory</h3>
                <button type="button" class="close" onclick="closeSubCategoryModal()">&times;</button>
            </div>
            <form id="subCategoryForm">
                @csrf
                <div class="form-group">
                    <label for="subCategoryName">Subcategory Name *</label>
                    <input type="text" id="subCategoryName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="subCategoryDescription">Description</label>
                    <textarea id="subCategoryDescription" name="description" rows="3"></textarea>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeSubCategoryModal()">Cancel</button>
                    <button type="submit" class="btn">Add Subcategory</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Category change handler
        document.getElementById('category').addEventListener('change', function() {
            const categoryId = this.value;
            const subCategorySelect = document.getElementById('sub_category');
            const addSubCategoryBtn = document.getElementById('addSubCategoryBtn');
            
            // Clear existing options
            subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
            
            // Enable/disable add subcategory button
            if (categoryId) {
                addSubCategoryBtn.disabled = false;
                
                // Fetch subcategories via AJAX
                fetch(`/admin/categories/${categoryId}/subcategories`)
                    .then(response => response.json())
                    .then(subcategories => {
                        subcategories.forEach(subCat => {
                            const option = document.createElement('option');
                            option.value = subCat.id;
                            option.textContent = subCat.name;
                            subCategorySelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching subcategories:', error);
                    });
            } else {
                addSubCategoryBtn.disabled = true;
            }
        });
        
        // Add subcategory button handler
        document.getElementById('addSubCategoryBtn').addEventListener('click', function() {
            const categoryId = document.getElementById('category').value;
            if (categoryId) {
                document.getElementById('subCategoryModal').style.display = 'block';
            }
        });
        
        // Modal functions
        function closeSubCategoryModal() {
            document.getElementById('subCategoryModal').style.display = 'none';
            document.getElementById('subCategoryForm').reset();
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('subCategoryModal');
            if (event.target == modal) {
                closeSubCategoryModal();
            }
        }
        
        // Handle subcategory form submission
        document.getElementById('subCategoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const categoryId = document.getElementById('category').value;
            const formData = new FormData(this);
            formData.append('category_id', categoryId);
            
            fetch('/admin/subcategories', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add new subcategory to dropdown
                    const subCategorySelect = document.getElementById('sub_category');
                    const option = document.createElement('option');
                    option.value = data.subcategory.id;
                    option.textContent = data.subcategory.name;
                    option.selected = true;
                    subCategorySelect.appendChild(option);
                    
                    // Close modal
                    closeSubCategoryModal();
                    
                    // Show success message
                    alert('Subcategory added successfully!');
                } else {
                    alert('Error adding subcategory: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding subcategory. Please try again.');
            });
        });

        // File input handling for multiple images
        const fileInput = document.getElementById('images');
        const fileDisplay = document.getElementById('fileDisplay');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const altTextContainer = document.getElementById('altTextContainer');
        const altTextInputs = document.getElementById('altTextInputs');
        
        let selectedFiles = [];
        
        fileInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            selectedFiles = files;
            
            if (files.length > 0) {
                fileDisplay.classList.add('has-file');
                fileDisplay.innerHTML = `<span>✅ ${files.length} image(s) selected</span>`;
                
                // Show preview container
                imagePreviewContainer.style.display = 'block';
                imagePreviewContainer.innerHTML = '';
                
                // Show alt text container
                altTextContainer.style.display = 'block';
                altTextInputs.innerHTML = '';
                
                // Create previews and alt text inputs for each file
                files.forEach((file, index) => {
                    // Create image preview
                    const previewItem = document.createElement('div');
                    previewItem.className = 'image-preview-item';
                    
                    const img = document.createElement('img');
                    img.className = 'preview-image';
                    
                    const removeBtn = document.createElement('button');
                    removeBtn.className = 'remove-image';
                    removeBtn.innerHTML = '×';
                    removeBtn.type = 'button';
                    removeBtn.onclick = () => removeImage(index);
                    
                    const fileName = document.createElement('small');
                    fileName.textContent = file.name;
                    fileName.style.textAlign = 'center';
                    fileName.style.marginTop = '0.25rem';
                    fileName.style.color = '#666';
                    
                    previewItem.appendChild(removeBtn);
                    previewItem.appendChild(img);
                    previewItem.appendChild(fileName);
                    imagePreviewContainer.appendChild(previewItem);
                    
                    // Load image preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                    
                    // Create alt text input
                    const altTextDiv = document.createElement('div');
                    altTextDiv.className = 'alt-text-input';
                    
                    const altLabel = document.createElement('label');
                    altLabel.textContent = `Alt text for image ${index + 1} (${file.name}):`;
                    
                    const altInput = document.createElement('input');
                    altInput.type = 'text';
                    altInput.name = `alt_texts[${index}]`;
                    altInput.placeholder = 'Describe this image...';
                    
                    altTextDiv.appendChild(altLabel);
                    altTextDiv.appendChild(altInput);
                    altTextInputs.appendChild(altTextDiv);
                });
            } else {
                fileDisplay.classList.remove('has-file');
                fileDisplay.innerHTML = '<span>📷 Click to select product images (JPG, PNG, GIF - Max 2MB each, multiple files allowed)</span>';
                imagePreviewContainer.style.display = 'none';
                altTextContainer.style.display = 'none';
            }
        });
        
        function removeImage(indexToRemove) {
            // Create new file list without the removed file
            const dt = new DataTransfer();
            selectedFiles.forEach((file, index) => {
                if (index !== indexToRemove) {
                    dt.items.add(file);
                }
            });
            
            // Update the file input
            fileInput.files = dt.files;
            
            // Trigger change event to refresh previews
            fileInput.dispatchEvent(new Event('change'));
        }
    </script>
</div>
@endsection