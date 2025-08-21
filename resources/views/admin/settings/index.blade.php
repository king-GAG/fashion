@extends('admin.layouts.app')

@section('title', 'Website Settings')

@section('page-title', 'Website Settings')

@section('content')
<div class="content-card">
    <style>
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
            padding-bottom: 1rem;
            border-bottom: 2px solid #f8f9fa;
        }
        
        .header h2 {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 600;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8B4513 0%, #DAA520 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        
        .settings-container {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }
        
        .setting-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .setting-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .setting-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .setting-description {
            color: #6c757d;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .file-input-container {
            position: relative;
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
            padding: 1rem;
            border: 2px dashed #e1e5e9;
            border-radius: 8px;
            background: #f8f9fa;
            transition: border-color 0.3s;
            cursor: pointer;
            min-height: 120px;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }
        
        .file-input-display:hover {
            border-color: #8B4513;
            background: #f5f3f0;
        }
        
        .file-input-display.has-file {
            border-style: solid;
            border-color: #28a745;
            background: #d4edda;
        }
        
        .upload-icon {
            font-size: 2rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .upload-text {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .current-background {
            margin-top: 1rem;
        }
        
        .background-preview {
            max-width: 300px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 2px solid #e9ecef;
        }
        
        .no-background {
            padding: 2rem;
            text-align: center;
            background: #f8f9fa;
            border-radius: 8px;
            color: #6c757d;
            border: 2px dashed #dee2e6;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .settings-container {
                padding: 1.5rem;
            }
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
            <h2>Website Settings</h2>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="settings-container">

            <!-- Header Text Section -->
            <div class="setting-section">
                <h3 class="setting-title">Header Text</h3>
                <p class="setting-description">
                    Set the header text that appears on your website. This is typically your store name or tagline.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.header') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="header_text">Header Text</label>
                        <input type="text" id="header_text" name="header_text" class="form-control" value="{{ $settings['header_text'] }}" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                        
                        @error('header_text')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Header Text</button>
                </form>
            </div>
            
            <!-- Store Icon Section -->
            <div class="setting-section">
                <h3 class="setting-title">Store Icon</h3>
                <p class="setting-description">
                    Upload your store icon or logo. This will be displayed in the navigation bar and other prominent places.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.store-icon') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="store_icon">Choose Store Icon</label>
                        <div class="file-input-container">
                            <input type="file" id="store_icon" name="store_icon" class="file-input" accept="image/*" onchange="previewImage(this, 'iconDisplay')">
                            <div class="file-input-display" id="iconDisplay">
                                <div class="upload-icon">🏪</div>
                                <div class="upload-text">
                                    <strong>Click to upload</strong> or drag and drop<br>
                                    <small>PNG, JPG, GIF, SVG up to 2MB</small>
                                </div>
                            </div>
                        </div>
                        
                        @error('store_icon')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Store Icon</button>
                </form>
                
                <div class="current-background">
                    <h4 style="margin-bottom: 1rem; color: #2c3e50;">Current Store Icon</h4>
                    @if($settings['store_icon'])
                        <img src="{{ asset('storage/' . $settings['store_icon']) }}" alt="Current Store Icon" class="background-preview" style="max-width: 150px; max-height: 150px;">
                    @else
                        <div class="no-background">
                            <p>No store icon uploaded yet</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Footer Information Section -->
            <div class="setting-section">
                <h3 class="setting-title">Footer Information</h3>
                <p class="setting-description">
                    Set the footer text and copyright information that appears at the bottom of your website.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.footer') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="footer_text">Footer Text</label>
                        <textarea id="footer_text" name="footer_text" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da; min-height: 100px;">{{ $settings['footer_text'] }}</textarea>
                        
                        @error('footer_text')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="footer_copyright">Copyright Text</label>
                        <input type="text" id="footer_copyright" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] }}" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                        
                        @error('footer_copyright')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Footer Information</button>
                </form>
            </div>
            
            <!-- Theme Colors Section -->
            <div class="setting-section">
                <h3 class="setting-title">Theme Colors</h3>
                <p class="setting-description">
                    Customize the colors used throughout your website to match your brand identity.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.theme-colors') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="theme_color">Primary Color</label>
                        <div style="display: flex; align-items: center;">
                            <input type="color" id="theme_color" name="theme_color" value="{{ $settings['theme_color'] }}" style="width: 50px; height: 50px; border: none; padding: 0; cursor: pointer;">
                            <input type="text" value="{{ $settings['theme_color'] }}" id="theme_color_text" style="margin-left: 10px; padding: 0.5rem; border-radius: 8px; border: 1px solid #ced4da;" readonly>
                        </div>
                        
                        @error('theme_color')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="secondary_color">Secondary Color</label>
                        <div style="display: flex; align-items: center;">
                            <input type="color" id="secondary_color" name="secondary_color" value="{{ $settings['secondary_color'] }}" style="width: 50px; height: 50px; border: none; padding: 0; cursor: pointer;">
                            <input type="text" value="{{ $settings['secondary_color'] }}" id="secondary_color_text" style="margin-left: 10px; padding: 0.5rem; border-radius: 8px; border: 1px solid #ced4da;" readonly>
                        </div>
                        
                        @error('secondary_color')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="accent_color">Accent Color</label>
                        <div style="display: flex; align-items: center;">
                            <input type="color" id="accent_color" name="accent_color" value="{{ $settings['accent_color'] }}" style="width: 50px; height: 50px; border: none; padding: 0; cursor: pointer;">
                            <input type="text" value="{{ $settings['accent_color'] }}" id="accent_color_text" style="margin-left: 10px; padding: 0.5rem; border-radius: 8px; border: 1px solid #ced4da;" readonly>
                        </div>
                        
                        @error('accent_color')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Theme Colors</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function previewImage(input, displayId) {
            const fileDisplay = document.getElementById(displayId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    fileDisplay.innerHTML = `
                        <img src="${e.target.result}" style="max-width: 200px; max-height: 120px; border-radius: 4px; object-fit: cover;">
                        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #28a745;">
                            <strong>✓ Image selected</strong>
                        </div>
                    `;
                    fileDisplay.classList.add('has-file');
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Update color input text when color picker changes
        document.addEventListener('DOMContentLoaded', function() {
            const colorInputs = ['theme_color', 'secondary_color', 'accent_color'];
            
            colorInputs.forEach(function(id) {
                const colorPicker = document.getElementById(id);
                const textInput = document.getElementById(id + '_text');
                
                if (colorPicker && textInput) {
                    colorPicker.addEventListener('input', function() {
                        textInput.value = this.value;
                    });
                }
            });
        });
    </script>
</div>
@endsection