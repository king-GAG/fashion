@extends('admin.layouts.app')

@section('title', 'Admin Profile')

@section('page-title', 'Admin Profile')

@section('content')
<style>
    .profile-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .profile-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }
    
    .profile-title {
        font-size: 2rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .profile-subtitle {
        color: #6c757d;
        font-size: 1rem;
    }
    
    .profile-section {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-description {
        color: #6c757d;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #495057;
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid #ced4da;
        font-size: 1rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        border: none;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }
    
    .btn-primary {
        background-color: #007bff;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #0056b3;
        transform: translateY(-1px);
    }
    
    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
    
    .alert-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }
    
    .current-info {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #007bff;
    }
    
    .current-info strong {
        color: #2c3e50;
    }
</style>

<div class="profile-container">
    <div class="profile-header">
        <h1 class="profile-title">
            <i class="fas fa-user-circle"></i>
            Admin Profile
        </h1>
        <p class="profile-subtitle">Manage your account information and security settings</p>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif
    
    <!-- Profile Information Section -->
    <div class="profile-section">
        <h3 class="section-title">
            <i class="fas fa-user"></i>
            Profile Information
        </h3>
        <p class="section-description">
            Update your account's profile information including your name and email address.
        </p>
        
        <div class="current-info">
            <strong>Current Name:</strong> {{ $user->name }}<br>
            <strong>Current Email:</strong> {{ $user->email }}
        </div>
        
        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                
                @error('name')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                
                @error('email')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                Update Profile
            </button>
        </form>
    </div>
    
    <!-- Password Update Section -->
    <div class="profile-section">
        <h3 class="section-title">
            <i class="fas fa-lock"></i>
            Update Password
        </h3>
        <p class="section-description">
            Ensure your account is using a long, random password to stay secure.
        </p>
        
        <form method="POST" action="{{ route('admin.profile.password') }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required>
                
                @error('current_password')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required>
                
                @error('new_password')
                    <div style="color: #dc3545; font-size: 0.875rem; margin-top: 0.5rem;">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-key"></i>
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection