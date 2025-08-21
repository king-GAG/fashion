@extends('admin.layouts.app')

@section('title', 'Admin Settings')

@section('page-title', 'Admin Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Settings Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.settings.catalog') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-store"></i> Catalog Settings
                    </a>
                    <a href="{{ route('admin.settings.admin') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-cog"></i> Admin Settings
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Admin Dashboard Settings</h4>
                    <small class="text-muted">Manage admin dashboard appearance and functionality</small>
                </div>
                <div class="card-body">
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
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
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
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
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
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid #ced4da;
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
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
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="settings-container">
            <!-- Website Information Section -->
            <div class="setting-section">
                <h3 class="setting-title">Website Information</h3>
                <p class="setting-description">
                    Configure basic information about your website and admin dashboard.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.admin.update') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="website_title">Website Title</label>
                        <input type="text" id="website_title" name="website_title" class="form-control" value="{{ old('website_title', $settings['website_title'] ?? 'Fashion E-Catalog') }}" required>
                        <small class="text-muted">This appears in the browser tab and admin dashboard.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_text">Hero Section Title</label>
                        <input type="text" id="hero_text" name="hero_text" class="form-control" value="{{ old('hero_text', $settings['hero_text'] ?? 'Welcome to Fashion E-Catalog') }}" required>
                        <small class="text-muted">Main title displayed on the homepage hero section.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_tagline">Hero Tagline</label>
                        <input type="text" id="hero_tagline" name="hero_tagline" class="form-control" value="{{ old('hero_tagline', $settings['hero_tagline'] ?? '') }}">
                        <small class="text-muted">Short tagline displayed below the hero title.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_subtitle">Hero Subtitle</label>
                        <textarea id="hero_subtitle" name="hero_subtitle" class="form-control" rows="3">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                        <small class="text-muted">Longer description displayed in the hero section.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Website Information</button>
                </form>
            </div>
            
            <!-- Admin Theme Section -->
            <div class="setting-section">
                <h3 class="setting-title">Admin Dashboard Theme</h3>
                <p class="setting-description">
                    Customize the appearance of your admin dashboard interface.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.admin') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="admin_theme_color">Admin Theme Color</label>
                        <div style="display: flex; align-items: center;">
                            <input type="color" id="admin_theme_color" name="admin_theme_color" value="{{ old('admin_theme_color', $settings['admin_theme_color'] ?? '#8B4513') }}" style="width: 50px; height: 50px; border: none; padding: 0; cursor: pointer;">
                            <input type="text" value="{{ old('admin_theme_color', $settings['admin_theme_color'] ?? '#8B4513') }}" id="admin_theme_color_text" style="margin-left: 10px; padding: 0.5rem; border-radius: 8px; border: 1px solid #ced4da;" readonly>
                        </div>
                        <small class="text-muted">This color will be used for buttons, links, and accents in the admin dashboard.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Admin Theme</button>
                </form>
            </div>
            
            <!-- Security Section -->
            <div class="setting-section">
                <h3 class="setting-title">Security Settings</h3>
                <p class="setting-description">
                    Manage your admin account security and password.
                </p>
                
                <form method="POST" action="{{ route('admin.settings.password') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required>
                        <small class="text-muted">Password must be at least 8 characters long.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password_confirmation">Confirm New Password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-danger">Update Password</button>
                </form>
            </div>
            
            <!-- System Information Section -->
            <div class="setting-section">
                <h3 class="setting-title">System Information</h3>
                <p class="setting-description">
                    View information about your system and application.
                </p>
                
                <div class="row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div class="info-card" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #8B4513;">
                        <h5 style="margin: 0 0 0.5rem 0; color: #2c3e50;">Laravel Version</h5>
                        <p style="margin: 0; color: #6c757d;">{{ app()->version() }}</p>
                    </div>
                    
                    <div class="info-card" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #28a745;">
                        <h5 style="margin: 0 0 0.5rem 0; color: #2c3e50;">PHP Version</h5>
                        <p style="margin: 0; color: #6c757d;">{{ PHP_VERSION }}</p>
                    </div>
                    
                    <div class="info-card" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #17a2b8;">
                        <h5 style="margin: 0 0 0.5rem 0; color: #2c3e50;">Environment</h5>
                        <p style="margin: 0; color: #6c757d;">{{ app()->environment() }}</p>
                    </div>
                    
                    <div class="info-card" style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107;">
                        <h5 style="margin: 0 0 0.5rem 0; color: #2c3e50;">Debug Mode</h5>
                        <p style="margin: 0; color: #6c757d;">{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Update color input text when color picker changes
        document.addEventListener('DOMContentLoaded', function() {
            const colorPicker = document.getElementById('admin_theme_color');
            const textInput = document.getElementById('admin_theme_color_text');
            
            if (colorPicker && textInput) {
                colorPicker.addEventListener('input', function() {
                    textInput.value = this.value;
                });
            }
        });
    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection