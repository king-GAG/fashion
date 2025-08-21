@extends('admin.layouts.app')

@section('title', 'Bulk Upload Slider Images')

@section('page-title', 'Bulk Upload Slider Images')

@section('top-bar-actions')
    <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">
        Back to Slider Images
    </a>
@endsection

@section('content')
    <div class="content-card">
        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data" id="bulk-upload-form">
            @csrf
            
            <div class="form-group">
                <label for="images">Select Multiple Images</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple required>
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Select multiple images for slider. Recommended size: 1200x400px. Max file size: 2MB each.</div>
                @error('images')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
                @error('images.*')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Preview Container -->
            <div id="preview-container" style="display: none; margin-top: 20px;">
                <h5>Selected Images Preview:</h5>
                <div id="images-preview" style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;"></div>
            </div>
            
            <!-- Dynamic Title and Description Fields -->
            <div id="details-container" style="display: none; margin-top: 30px;">
                <h5>Image Details (Optional):</h5>
                <div id="image-details"></div>
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" id="upload-btn" disabled>
                    Upload Slider Images
                </button>
                <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    document.getElementById('images').addEventListener('change', function(e) {
        const files = e.target.files;
        const previewContainer = document.getElementById('preview-container');
        const imagesPreview = document.getElementById('images-preview');
        const detailsContainer = document.getElementById('details-container');
        const imageDetails = document.getElementById('image-details');
        const uploadBtn = document.getElementById('upload-btn');
        
        // Clear previous previews and details
        imagesPreview.innerHTML = '';
        imageDetails.innerHTML = '';
        
        if (files.length > 0) {
            previewContainer.style.display = 'block';
            detailsContainer.style.display = 'block';
            uploadBtn.disabled = false;
            
            Array.from(files).forEach((file, index) => {
                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewDiv = document.createElement('div');
                    previewDiv.style.cssText = 'width: 200px; text-align: center;';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${index + 1}" 
                             style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                        <div style="font-size: 0.8rem; margin-top: 5px; color: #666;">Image ${index + 1}</div>
                    `;
                    imagesPreview.appendChild(previewDiv);
                };
                reader.readAsDataURL(file);
                
                // Create detail fields
                const detailDiv = document.createElement('div');
                detailDiv.style.cssText = 'border: 1px solid #e0e0e0; padding: 15px; margin-bottom: 15px; border-radius: 4px;';
                detailDiv.innerHTML = `
                    <h6 style="margin-bottom: 15px; color: #333;">Image ${index + 1}: ${file.name}</h6>
                    <div class="form-group">
                        <label for="title_${index}">Title (Optional)</label>
                        <input type="text" class="form-control" id="title_${index}" name="titles[${index}]" 
                               placeholder="Enter title for this image">
                    </div>
                    <div class="form-group">
                        <label for="description_${index}">Description (Optional)</label>
                        <textarea class="form-control" id="description_${index}" name="descriptions[${index}]" 
                                  rows="2" placeholder="Enter description for this image"></textarea>
                    </div>
                `;
                imageDetails.appendChild(detailDiv);
            });
        } else {
            previewContainer.style.display = 'none';
            detailsContainer.style.display = 'none';
            uploadBtn.disabled = true;
        }
    });
</script>
@endsection