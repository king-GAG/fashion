@extends('admin.layouts.app')

@section('title', 'Catalog Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Settings Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.settings.catalog') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-store"></i> Catalog Settings
                    </a>
                    <a href="{{ route('admin.settings.admin') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog"></i> Admin Settings
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="content-card">
    <style>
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
        
        .delete-icon-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }
        
        .delete-icon-btn:hover {
            background: #c82333;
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
    
    <div class="container">
        <div class="header">
            <h2>Catalog Settings</h2>
            <div>
                <a href="{{ route('admin.settings.admin') }}" class="btn btn-secondary">Admin Settings</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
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
                    Set the header text that appears on your catalog website. This is typically your store name or tagline.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.catalog.update') }}">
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
                    Upload your store icon or logo. This will be displayed in the navigation bar and other prominent places on your catalog.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.catalog.update') }}" enctype="multipart/form-data">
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
                        <div>
                            <img src="{{ asset('storage/' . $settings['store_icon']) }}" alt="Current Store Icon" class="background-preview" style="max-width: 150px; max-height: 150px;">
                            <br>
                            <form method="POST" action="{{ route('admin.settings.icon.delete') }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-icon-btn" onclick="return confirm('Are you sure you want to delete this icon?')">Delete Icon</button>
                            </form>
                        </div>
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
                    Set the footer text that appears at the bottom of your catalog website.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.catalog.update') }}">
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
                        <label for="contact_phone">Contact Phone</label>
                        <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] }}" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                        
                        @error('contact_phone')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] }}" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                        
                        @error('contact_email')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_address">Contact Address</label>
                        <textarea id="contact_address" name="contact_address" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da; min-height: 80px;">{{ $settings['contact_address'] }}</textarea>
                        
                        @error('contact_address')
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
                <h3 class="setting-title">Catalog Theme Colors</h3>
                <p class="setting-description">
                    Customize the colors used throughout your catalog website to match your brand identity.
                </p>
                
                <!-- Color Presets -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: #2c3e50; font-size: 1.1rem;">Quick Color Themes</h4>
                    <p style="margin-bottom: 1rem; color: #666; font-size: 0.9rem;">Choose from our curated color combinations or customize your own below.</p>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                        <!-- Theme 1: Classic Navy -->
                        <div class="color-preset" data-primary="#2C3E50" data-secondary="#34495E" data-accent="#3498DB" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 1rem; cursor: pointer; transition: all 0.3s ease;">
                            <div style="display: flex; gap: 8px; margin-bottom: 0.5rem;">
                                <div style="width: 30px; height: 30px; background: #2C3E50; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #34495E; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #3498DB; border-radius: 6px;"></div>
                            </div>
                            <h5 style="margin: 0; font-size: 0.9rem; color: #2c3e50;">Classic Navy</h5>
                            <p style="margin: 0; font-size: 0.8rem; color: #666;">Professional & Trustworthy</p>
                        </div>
                        
                        <!-- Theme 2: Warm Earth -->
                        <div class="color-preset" data-primary="#8B4513" data-secondary="#A0522D" data-accent="#CD853F" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 1rem; cursor: pointer; transition: all 0.3s ease;">
                            <div style="display: flex; gap: 8px; margin-bottom: 0.5rem;">
                                <div style="width: 30px; height: 30px; background: #8B4513; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #A0522D; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #CD853F; border-radius: 6px;"></div>
                            </div>
                            <h5 style="margin: 0; font-size: 0.9rem; color: #2c3e50;">Warm Earth</h5>
                            <p style="margin: 0; font-size: 0.8rem; color: #666;">Natural & Cozy</p>
                        </div>
                        
                        <!-- Theme 3: Modern Slate -->
                        <div class="color-preset" data-primary="#475569" data-secondary="#64748B" data-accent="#94A3B8" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 1rem; cursor: pointer; transition: all 0.3s ease;">
                            <div style="display: flex; gap: 8px; margin-bottom: 0.5rem;">
                                <div style="width: 30px; height: 30px; background: #475569; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #64748B; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #94A3B8; border-radius: 6px;"></div>
                            </div>
                            <h5 style="margin: 0; font-size: 0.9rem; color: #2c3e50;">Modern Slate</h5>
                            <p style="margin: 0; font-size: 0.8rem; color: #666;">Contemporary & Clean</p>
                        </div>
                        
                        <!-- Theme 4: Elegant Charcoal -->
                        <div class="color-preset" data-primary="#374151" data-secondary="#4B5563" data-accent="#6B7280" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 1rem; cursor: pointer; transition: all 0.3s ease;">
                            <div style="display: flex; gap: 8px; margin-bottom: 0.5rem;">
                                <div style="width: 30px; height: 30px; background: #374151; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #4B5563; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #6B7280; border-radius: 6px;"></div>
                            </div>
                            <h5 style="margin: 0; font-size: 0.9rem; color: #2c3e50;">Elegant Charcoal</h5>
                            <p style="margin: 0; font-size: 0.8rem; color: #666;">Sophisticated & Minimal</p>
                        </div>
                        
                        <!-- Theme 5: Soft Neutral -->
                        <div class="color-preset" data-primary="#6B7280" data-secondary="#9CA3AF" data-accent="#D1D5DB" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 1rem; cursor: pointer; transition: all 0.3s ease;">
                            <div style="display: flex; gap: 8px; margin-bottom: 0.5rem;">
                                <div style="width: 30px; height: 30px; background: #6B7280; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #9CA3AF; border-radius: 6px;"></div>
                                <div style="width: 30px; height: 30px; background: #D1D5DB; border-radius: 6px;"></div>
                            </div>
                            <h5 style="margin: 0; font-size: 0.9rem; color: #2c3e50;">Soft Neutral</h5>
                            <p style="margin: 0; font-size: 0.8rem; color: #666;">Light & Airy</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('admin.settings.catalog.update') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="theme_color">Theme Color</label>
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
                    
                    <button type="submit" class="btn btn-primary">Update Theme Color</button>
                </form>
            </div>
            
            <!-- Typography Section -->
            <div class="setting-section">
                <h3 class="setting-title">Typography</h3>
                <p class="setting-description">
                    Customize the fonts used in your catalog to enhance readability and brand consistency.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.catalog.update') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="primary_font">Primary Font</label>
                        <select id="primary_font" name="primary_font" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                            <option value="Inter" {{ ($settings['primary_font'] ?? 'Inter') == 'Inter' ? 'selected' : '' }}>Inter</option>
                            <option value="Roboto" {{ ($settings['primary_font'] ?? '') == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                            <option value="Open Sans" {{ ($settings['primary_font'] ?? '') == 'Open Sans' ? 'selected' : '' }}>Open Sans</option>
                            <option value="Lato" {{ ($settings['primary_font'] ?? '') == 'Lato' ? 'selected' : '' }}>Lato</option>
                            <option value="Poppins" {{ ($settings['primary_font'] ?? '') == 'Poppins' ? 'selected' : '' }}>Poppins</option>
                            <option value="Montserrat" {{ ($settings['primary_font'] ?? '') == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                        </select>
                        
                        @error('primary_font')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="heading_font">Heading Font</label>
                        <select id="heading_font" name="heading_font" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ced4da;">
                            <option value="Inter" {{ ($settings['heading_font'] ?? 'Inter') == 'Inter' ? 'selected' : '' }}>Inter</option>
                            <option value="Roboto" {{ ($settings['heading_font'] ?? '') == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                            <option value="Open Sans" {{ ($settings['heading_font'] ?? '') == 'Open Sans' ? 'selected' : '' }}>Open Sans</option>
                            <option value="Lato" {{ ($settings['heading_font'] ?? '') == 'Lato' ? 'selected' : '' }}>Lato</option>
                            <option value="Poppins" {{ ($settings['heading_font'] ?? '') == 'Poppins' ? 'selected' : '' }}>Poppins</option>
                            <option value="Montserrat" {{ ($settings['heading_font'] ?? '') == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                            <option value="Playfair Display" {{ ($settings['heading_font'] ?? '') == 'Playfair Display' ? 'selected' : '' }}>Playfair Display</option>
                            <option value="Merriweather" {{ ($settings['heading_font'] ?? '') == 'Merriweather' ? 'selected' : '' }}>Merriweather</option>
                        </select>
                        
                        @error('heading_font')
                            <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Typography</button>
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
            
            // Color preset functionality
            const colorPresets = document.querySelectorAll('.color-preset');
            
            colorPresets.forEach(function(preset) {
                preset.addEventListener('click', function() {
                    const primary = this.getAttribute('data-primary');
                    
                    // Update color picker and text input
                    document.getElementById('theme_color').value = primary;
                    document.getElementById('theme_color_text').value = primary;
                    
                    // Visual feedback
                    colorPresets.forEach(p => p.style.borderColor = '#e0e0e0');
                    this.style.borderColor = '#3498db';
                    this.style.boxShadow = '0 2px 8px rgba(52, 152, 219, 0.2)';
                });
                
                preset.addEventListener('mouseenter', function() {
                    if (this.style.borderColor !== 'rgb(52, 152, 219)') {
                        this.style.borderColor = '#bdc3c7';
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
                    }
                });
                
                preset.addEventListener('mouseleave', function() {
                    if (this.style.borderColor !== 'rgb(52, 152, 219)') {
                        this.style.borderColor = '#e0e0e0';
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'none';
                    }
                });
            });
        });
    </script>
</div>
@endsection