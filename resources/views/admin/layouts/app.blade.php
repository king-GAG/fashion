<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Fashion E-Catalog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: {{ App\Models\Setting::get('admin_theme_color', '#2C3E50') }};
            --primary-rgb: 44, 62, 80;
            --secondary-color: {{ App\Models\Setting::get('secondary_color', '#34495E') }};
            --accent-color: {{ App\Models\Setting::get('accent_color', '#5D4037') }};
            --background-primary: #FFFFFF;
            --background-secondary: #FFFFFF;
            --background-tertiary: #F8F9FA;
            --bg-color: #f5f5f5;
            --bg-light: #f8f9fa;
            --text-primary: #2C3E50;
            --text-secondary: #5A6C7D;
            --text-color: #333;
            --text-muted: #6c757d;
            --border-color: #E9ECEF;
            --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-large: 0 8px 24px rgba(0, 0, 0, 0.12);
            --gradient-primary: linear-gradient(135deg, #FFFFFF 0%, #F8F9FA 100%);
            --gradient-card: #FFFFFF;
            --border-radius: 8px;
            --radius: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--background-tertiary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: white;
            box-shadow: var(--shadow-light);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            text-align: center;
        }
        
        .sidebar-user {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }
        
        .welcome-text {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu {
            flex: 1;
            padding: 1.5rem 0;
            overflow-y: auto;
        }
        
        .sidebar-menu-item {
            display: block;
            padding: 0.75rem 1.5rem;
            color: var(--text-primary);
            text-decoration: none;
            transition: var(--transition);
            border-left: 3px solid transparent;
            display: flex;
            align-items: center;
        }
        
        .sidebar-menu-item:not(.active) {
            color: var(--text-muted);
        }
        
        .sidebar-menu-item:hover, .sidebar-menu-item.active {
            background-color: rgba(44, 62, 80, 0.05);
            border-left-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .sidebar-menu-icon {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .sidebar-menu-text {
            font-weight: 500;
        }
        
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }
        
        .btn {
            padding: 0.375rem 0.75rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: var(--transition);
            display: inline-block;
            text-align: center;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .btn-outline-secondary {
            color: var(--text-color);
            border: 1px solid var(--border-color);
            background: none;
            width: 100%;
        }
        
        .btn-outline-secondary:hover {
            background-color: var(--bg-light);
        }
        
        .navbar-brand {
            color: var(--text-primary);
            text-decoration: none;
        }
        
        .navbar-nav {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }
        
        .nav-item {
            display: inline-block;
        }
        
        .nav-link {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 0;
            transition: var(--transition);
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        .nav-link.active {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 2rem;
            transition: var(--transition);
            margin-left: 250px;
        }
        
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .top-bar-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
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
        
        .btn-secondary {
            background: var(--background-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
        
        .btn-secondary:hover {
            background: var(--background-secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-light);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }
        
        .content-card {
            background: var(--background-primary);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: var(--border-radius);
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
        
        /* Form Styles */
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
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }
        
        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        .table th {
            background: var(--background-tertiary);
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        .table tr:hover {
            background: var(--background-tertiary);
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
        }
        
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                padding: 0.5rem;
            }
            
            .sidebar-menu-item {
                padding: 0.5rem 1rem;
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .sidebar-menu-item:hover,
            .sidebar-menu-item.active {
                border-left-color: transparent;
                border-bottom-color: var(--accent-color);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }
            
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .top-bar-actions {
                width: 100%;
                justify-content: space-between;
            }
        }
        
        @media (max-width: 576px) {
            .sidebar-menu {
                flex-direction: column;
            }
            
            .sidebar-menu-item {
                width: 100%;
            }
            
            .content-card {
                padding: 1.5rem 1rem;
            }
        }
        
        /* Custom Styles */
        @yield('styles')
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">Fashion E-Catalog Admin</a>
        </div>
        
        <div class="sidebar-user">
            <div class="welcome-text">Welcome, {{ auth('admin')->user()->name }}</div>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="sidebar-menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                <span class="sidebar-menu-text">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.categories.index') }}" class="sidebar-menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon"><i class="fas fa-tags"></i></span>
                <span class="sidebar-menu-text">Categories</span>
            </a>
            
            <a href="{{ route('admin.slider.index') }}" class="sidebar-menu-item {{ request()->routeIs('admin.slider.*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon"><i class="fas fa-images"></i></span>
                <span class="sidebar-menu-text">Slider Images</span>
            </a>
            
            <a href="{{ route('admin.profile') }}" class="sidebar-menu-item {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon"><i class="fas fa-user-circle"></i></span>
                <span class="sidebar-menu-text">Admin Profile</span>
            </a>
            
            <a href="{{ route('admin.settings.catalog') }}" class="sidebar-menu-item {{ request()->routeIs('admin.settings.catalog*') ? 'active' : '' }}">
                <span class="sidebar-menu-icon"><i class="fas fa-palette"></i></span>
                <span class="sidebar-menu-text">Catalog Settings</span>
            </a>
            
            <a href="{{ route('home') }}" class="sidebar-menu-item" target="_blank">
                <span class="sidebar-menu-icon"><i class="fas fa-external-link-alt"></i></span>
                <span class="sidebar-menu-text">View Website</span>
            </a>
        </div>
        
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">Logout</button>
            </form>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            
            <div class="top-bar-actions">
                @yield('top-bar-actions')
            </div>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </div>
    
    @yield('scripts')
</body>
</html>