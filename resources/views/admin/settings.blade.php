@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('styles')
<style>
    .settings-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #dee2e6;
    }
        
    .setting-section {
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border-color);
    }
    
    .setting-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .setting-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .setting-description {
        color: var(--text-secondary);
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
        color: var(--text-primary);
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        font-size: 1rem;
        transition: var(--transition);
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
    }
    
    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }
    
    .btn-primary {
        background: var(--primary-color);
        color: white;
    }
    
    .btn-primary:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }
    
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 8px;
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
    
    .color-input-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .color-input {
        width: 50px;
        height: 50px;
        border: none;
        padding: 0;
        cursor: pointer;
        border-radius: 8px;
    }
    
    .color-text {
        flex: 1;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: #f8f9fa;
    }
    
    .error-text {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
</style>
@endsection

@section('content')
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
        <!-- Website Settings Section -->
        <div class="setting-section">
            <h3 class="setting-title">Website Settings</h3>
            <p class="setting-description">
                Customize the main title and hero text that appears on your website.
            </p>
            
            <form method="POST" action="{{ route('admin.settings.admin') }}">
                @csrf
                
                <div class="form-group">
                    <label for="website_title">Website Title</label>
                    <input type="text" id="website_title" name="website_title" class="form-control" value="{{ $settings['website_title'] }}" required>
                    @error('website_title')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="hero_text">Hero Text</label>
                    <textarea id="hero_text" name="hero_text" class="form-control" rows="3" required>{{ $settings['hero_text'] }}</textarea>
                    @error('hero_text')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="hero_tagline">Hero Tagline</label>
                    <input type="text" id="hero_tagline" name="hero_tagline" class="form-control" value="{{ $settings['hero_tagline'] ?? 'Temukan Gaya Anda' }}">
                    @error('hero_tagline')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="hero_subtitle">Hero Subtitle</label>
                    <textarea id="hero_subtitle" name="hero_subtitle" class="form-control" rows="2">{{ $settings['hero_subtitle'] ?? '"Dimana Setiap Benang Menceritakan Kisah, dan Setiap Kisah Memiliki Arti"' }}</textarea>
                    @error('hero_subtitle')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="admin_theme_color">Admin Theme Color</label>
                    <div class="color-input-group">
                        <input type="color" id="admin_theme_color" name="admin_theme_color" class="color-input" value="{{ $settings['admin_theme_color'] }}">
                        <input type="text" class="color-text" value="{{ $settings['admin_theme_color'] }}" id="admin_theme_color_text" readonly>
                    </div>
                    @error('admin_theme_color')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Update Website Settings</button>
            </form>
        </div>
        
        <!-- Password Settings Section -->
        <div class="setting-section">
            <h3 class="setting-title">Change Password</h3>
            <p class="setting-description">
                Update your admin login password for security.
            </p>
            
            <form method="POST" action="{{ route('admin.settings.password') }}">
                @csrf
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                    @error('current_password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                    @error('new_password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
        
        <!-- Website Content Settings Section -->
        <div class="setting-section">
            <h3 class="setting-title">Website Content</h3>
            <p class="setting-description">
                Manage the text content that appears on your website.
            </p>
            
            <form method="POST" action="{{ route('admin.settings.header') }}">
                @csrf
                
                <div class="form-group">
                    <label for="header_text">Header Text</label>
                    <input type="text" id="header_text" name="header_text" class="form-control" value="{{ $settings['header_text'] }}">
                    @error('header_text')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Update Header Text</button>
            </form>
            
            <hr style="margin: 2rem 0; border: none; border-top: 1px solid var(--border-color);">
            
            <form method="POST" action="{{ route('admin.settings.footer') }}">
                @csrf
                
                <div class="form-group">
                    <label for="footer_text">Footer Text</label>
                    <textarea id="footer_text" name="footer_text" class="form-control" rows="3">{{ $settings['footer_text'] }}</textarea>
                    @error('footer_text')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="footer_copyright">Copyright Text</label>
                    <input type="text" id="footer_copyright" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] }}">
                    @error('footer_copyright')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Update Footer Information</button>
            </form>
        </div>
        
        <!-- Theme Colors Section -->
        <div class="setting-section">
            <h3 class="setting-title">Website Theme Colors</h3>
            <p class="setting-description">
                Customize the colors used throughout your website to match your brand identity.
            </p>
            
            <form method="POST" action="{{ route('admin.settings.theme-colors') }}">
                @csrf
                
                <div class="form-group">
                    <label for="theme_color">Primary Color</label>
                    <div class="color-input-group">
                        <input type="color" id="theme_color" name="theme_color" class="color-input" value="{{ $settings['theme_color'] }}">
                        <input type="text" class="color-text" value="{{ $settings['theme_color'] }}" id="theme_color_text" readonly>
                    </div>
                    @error('theme_color')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="secondary_color">Secondary Color</label>
                    <div class="color-input-group">
                        <input type="color" id="secondary_color" name="secondary_color" class="color-input" value="{{ $settings['secondary_color'] }}">
                        <input type="text" class="color-text" value="{{ $settings['secondary_color'] }}" id="secondary_color_text" readonly>
                    </div>
                    @error('secondary_color')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="accent_color">Accent Color</label>
                    <div class="color-input-group">
                        <input type="color" id="accent_color" name="accent_color" class="color-input" value="{{ $settings['accent_color'] }}">
                        <input type="text" class="color-text" value="{{ $settings['accent_color'] }}" id="accent_color_text" readonly>
                    </div>
                    @error('accent_color')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Update Theme Colors</button>
            </form>
        </div>
    </div>
@endsection