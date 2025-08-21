<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ App\Models\Setting::get('website_description', 'Discover the latest fashion trends and styles in our comprehensive e-catalog. Browse through our curated collection of clothing, accessories, and fashion items.') }}">
    <meta name="keywords" content="fashion, clothing, style, trends, catalog, online shopping, apparel, accessories">
    <meta name="author" content="{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}">
    <meta name="robots" content="index, follow">
    <meta name="language" content="en">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}">
    <meta property="og:description" content="{{ App\Models\Setting::get('website_description', 'Discover the latest fashion trends and styles in our comprehensive e-catalog.') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:site_name" content="{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}">
    <meta name="twitter:description" content="{{ App\Models\Setting::get('website_description', 'Discover the latest fashion trends and styles in our comprehensive e-catalog.') }}">
    <meta name="twitter:image" content="{{ asset('images/twitter-card.jpg') }}">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Theme Color -->
    <meta name="theme-color" content="{{ App\Models\Setting::get('theme_color', '#2C3E50') }}">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $primaryFont = App\Models\Setting::get('primary_font', 'Inter');
        $headingFont = App\Models\Setting::get('heading_font', 'Inter');
        $themeColor = App\Models\Setting::get('theme_color', '#2C3E50');
        $secondaryColor = App\Models\Setting::get('secondary_color', '#34495E');
        $accentColor = App\Models\Setting::get('accent_color', '#5D4037');
        
        // Google Fonts URL
        $fontsToLoad = collect([$primaryFont, $headingFont])->unique()->map(function($font) {
            return str_replace(' ', '+', $font);
        })->implode('|');
    @endphp
    
    <link href="https://fonts.googleapis.com/css2?family={{ $fontsToLoad }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom Properties */
        :root {
            --primary-color: {{ $themeColor }};
            --secondary-color: {{ $secondaryColor }};
            --accent-color: {{ $accentColor }};
            --text-primary: #1a1a1a;
            --text-secondary: #666666;
            --text-light: #999999;
            --background-primary: #ffffff;
            --background-secondary: #faf9f7;
            --background-tertiary: #f5f3f0;
            --border-color: #e5e3e0;
            --shadow-light: rgba(44, 24, 16, 0.08);
            --shadow-medium: rgba(44, 24, 16, 0.12);
            --shadow-heavy: rgba(44, 24, 16, 0.2);
            --gradient-primary: linear-gradient(135deg, {{ $themeColor }} 0%, {{ $secondaryColor }} 100%);
            --gradient-accent: linear-gradient(135deg, {{ $accentColor }} 0%, #f4e080 100%);
            --font-primary: '{{ $headingFont }}', serif;
            --font-secondary: '{{ $primaryFont }}', sans-serif;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --border-radius: 16px;
            
            /* Spacing Variables */
            --spacing-xs: 0.25rem;
            --spacing-sm: 0.5rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            --spacing-2xl: 3rem;
        }

        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: var(--font-secondary);
            color: var(--text-primary);
            background-color: var(--background-primary);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Utility Classes for Spacing */
        .p-xs { padding: var(--spacing-xs); }
        .p-sm { padding: var(--spacing-sm); }
        .p-md { padding: var(--spacing-md); }
        .p-lg { padding: var(--spacing-lg); }
        .p-xl { padding: var(--spacing-xl); }
        .p-2xl { padding: var(--spacing-2xl); }
        
        .px-xs { padding-left: var(--spacing-xs); padding-right: var(--spacing-xs); }
        .px-sm { padding-left: var(--spacing-sm); padding-right: var(--spacing-sm); }
        .px-md { padding-left: var(--spacing-md); padding-right: var(--spacing-md); }
        .px-lg { padding-left: var(--spacing-lg); padding-right: var(--spacing-lg); }
        .px-xl { padding-left: var(--spacing-xl); padding-right: var(--spacing-xl); }
        
        .py-xs { padding-top: var(--spacing-xs); padding-bottom: var(--spacing-xs); }
        .py-sm { padding-top: var(--spacing-sm); padding-bottom: var(--spacing-sm); }
        .py-md { padding-top: var(--spacing-md); padding-bottom: var(--spacing-md); }
        .py-lg { padding-top: var(--spacing-lg); padding-bottom: var(--spacing-lg); }
        .py-xl { padding-top: var(--spacing-xl); padding-bottom: var(--spacing-xl); }
        
        .m-xs { margin: var(--spacing-xs); }
        .m-sm { margin: var(--spacing-sm); }
        .m-md { margin: var(--spacing-md); }
        .m-lg { margin: var(--spacing-lg); }
        .m-xl { margin: var(--spacing-xl); }
        .m-2xl { margin: var(--spacing-2xl); }
        
        .mx-auto { margin-left: auto; margin-right: auto; }
        .my-xs { margin-top: var(--spacing-xs); margin-bottom: var(--spacing-xs); }
        .my-sm { margin-top: var(--spacing-sm); margin-bottom: var(--spacing-sm); }
        .my-md { margin-top: var(--spacing-md); margin-bottom: var(--spacing-md); }
        .my-lg { margin-top: var(--spacing-lg); margin-bottom: var(--spacing-lg); }
        .my-xl { margin-top: var(--spacing-xl); margin-bottom: var(--spacing-xl); }
        .my-2xl { margin-top: var(--spacing-2xl); margin-bottom: var(--spacing-2xl); }
        
        .mb-xs { margin-bottom: var(--spacing-xs); }
        .mb-sm { margin-bottom: var(--spacing-sm); }
        .mb-md { margin-bottom: var(--spacing-md); }
        .mb-lg { margin-bottom: var(--spacing-lg); }
        .mb-xl { margin-bottom: var(--spacing-xl); }
        .mb-2xl { margin-bottom: var(--spacing-2xl); }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 0.75rem 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(229, 227, 224, 0.3);
            transition: var(--transition);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-md);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .icon-inner {
            width: 16px;
            height: 16px;
            background: var(--accent-color);
            border-radius: 4px;
        }

        .brand-text {
            font-family: var(--font-primary);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        /* Category Cards */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
            margin: var(--spacing-xl) 0;
            padding: 0 var(--spacing-md);
        }

        .category-card {
            background: var(--background-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: var(--spacing-lg);
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        /* Common card hover effects - consolidated */
        .category-card:hover,
        .subcategory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--accent-color);
        }

        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 48px var(--shadow-medium);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 48px var(--shadow-medium);
        }

        /* Common active card states - consolidated */
        .category-card.active,
        .subcategory-card.active {
            background: var(--accent-color);
            color: var(--primary-color);
            border-color: var(--accent-color);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--spacing-md);
            font-size: 1.5rem;
        }

        .category-card.active .category-icon {
            background: var(--primary-color);
            color: var(--accent-color);
        }

        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
        }

        .category-card.active .category-name {
            color: var(--primary-color);
        }

        .category-description {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.4;
        }

        .category-card.active .category-description {
            color: var(--primary-color);
            opacity: 0.9;
        }

        /* Subcategory Section */
        .subcategory-section {
            margin: var(--spacing-xl) 0;
            padding: var(--spacing-lg);
            background: var(--background-secondary);
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }

        .subcategory-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-md);
            margin-top: var(--spacing-md);
        }

        .subcategory-card {
            background: var(--background-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: var(--spacing-md);
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        /* Removed - consolidated above */

        .subcategory-card.active {
            background: var(--accent-color);
            color: var(--primary-color);
            border-color: var(--accent-color);
        }

        .subcategory-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
        }

        .subcategory-card.active .subcategory-name {
            color: var(--primary-color);
        }

        .subcategory-description {
            font-size: 0.8rem;
            color: var(--text-secondary);
            line-height: 1.3;
        }

        .subcategory-card.active .subcategory-description {
            color: var(--primary-color);
            opacity: 0.9;
        }

        /* Filters Section */
        .filters-section {
            display: flex;
            justify-content: center;
            gap: var(--spacing-xl);
            margin: var(--spacing-xl) 0;
            flex-wrap: wrap;
            padding: var(--spacing-lg);
            background: var(--background-secondary);
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-sm);
            min-width: 150px;
        }

        .filter-group label {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .filter-group select {
            padding: var(--spacing-sm);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--background-primary);
            color: var(--text-primary);
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-group select:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(93, 64, 55, 0.1);
        }

        .filter-group select:hover {
            border-color: var(--accent-color);
        }

        /* Hero Section */
        .hero {
            min-height: 55vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 6rem 0 4rem;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--background-secondary) 0%, var(--background-tertiary) 100%);
            z-index: -2;
        }

        .hero-content {
            text-align: center;
            z-index: 1;
        }

        .hero-title {
            font-family: var(--font-primary);
            font-size: 4rem;
            font-weight: 700;
            color: white;
            margin-bottom: var(--spacing-md);
            line-height: 1.1;
            position: relative;
            display: inline-block;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        .hero-title::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -50px;
            width: 40px;
            height: 40px;
            background: radial-gradient(circle, var(--accent-color) 0%, transparent 70%);
            border-radius: 50%;
            animation: sparkle 3s ease-in-out infinite;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            top: -20px;
            right: -50px;
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes sparkle {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.7; }
            50% { transform: scale(1.2) rotate(180deg); opacity: 1; }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .hero-subtitle {
            font-size: 1.4rem;
            color: white;
            margin-bottom: var(--spacing-xl);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            font-style: italic;
            position: relative;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        .hero-tagline {
            font-size: 1rem;
            color: #FFD700;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: var(--spacing-md);
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        /* Common Layout Components - Consolidated */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-xl);
        }

        .section {
            margin: var(--spacing-2xl) 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: var(--spacing-2xl);
            position: relative;
        }

        .section-title h2 {
            font-family: var(--font-primary);
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: var(--spacing-sm);
            font-weight: 600;
        }

        /* Common decorative underline */
        .section-title h2::after,
        #subCategoryTitle::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }

        #subCategoryTitle::after {
            bottom: -8px;
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--text-secondary);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: var(--spacing-lg);
            margin-top: var(--spacing-xl);
        }

        .product-card {
            background: var(--background-primary);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 8px 32px var(--shadow-light);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            border: 1px solid var(--border-color);
            height: 450px;
            display: flex;
            flex-direction: column;
        }

        /* Removed - consolidated above */

        .product-image {
            width: 100%;
            height: 200px;
            background: var(--background-tertiary);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        /* Image Loading States */
        .product-image {
            position: relative;
        }
        
        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .product-image img[style*="opacity: 0"] + .no-image,
        .product-image img[style*="opacity: 0"]::before {
            opacity: 1;
        }
        
        @keyframes loading {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        /* Image Fallback Styles */
        .image-fallback {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #6c757d;
            font-size: 1rem;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .image-fallback:hover {
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            border-color: #adb5bd;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
        }

        .product-image .no-image {
            color: #6c757d;
            font-size: 1.2rem;
        }

        .product-info {
            padding: var(--spacing-md);
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 0;
        }

        .product-category {
            color: var(--secondary-color);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: var(--spacing-sm);
        }

        .product-name {
            font-family: var(--font-primary);
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: var(--spacing-sm);
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            font-family: var(--font-primary);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent-color);
            margin-bottom: 0.75rem;
        }

        .product-description {
            color: #666;
            font-size: 0.85rem;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .product-tags {
            display: flex;
            flex-wrap: wrap;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-md);
        }

        .tag {
            background: var(--background-tertiary);
            color: var(--secondary-color);
            padding: 0.4rem var(--spacing-md);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .tag:hover {
            background: var(--accent-color);
            color: var(--primary-color);
            transform: translateY(-2px);
        }



        .no-products {
            text-align: center;
            padding: var(--spacing-2xl);
            color: #666;
        }

        .no-products h3 {
            font-size: 1.5rem;
            margin-bottom: var(--spacing-md);
        }

        .admin-link {
            position: fixed;
            bottom: var(--spacing-xl);
            right: var(--spacing-xl);
            background: linear-gradient(135deg, #8B4513 0%, #DAA520 100%);
            color: white;
            padding: var(--spacing-md) var(--spacing-lg);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }

        .admin-link:hover {
            transform: translateY(-2px);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-xl);
            margin: var(--spacing-2xl) 0;
            padding: 0 var(--spacing-md);
        }

        .stat-card {
            background: var(--background-primary);
            padding: var(--spacing-xl);
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: 0 8px 32px var(--shadow-light);
            transition: var(--transition);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-accent);
        }

        /* Removed - consolidated above */

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: var(--spacing-sm);
            font-family: var(--font-primary);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Search Bar Styles */
        .search-container {
            position: relative;
            z-index: 100;
            background: transparent;
            padding: var(--spacing-2xl) 0 0;
            margin: 0 auto;
            max-width: 1200px;
            transition: transform 0.3s ease, opacity 0.3s ease;
            width: 100%;
        }

        .search-container.hidden {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        .search-wrapper {
            position: relative;
            max-width: 400px;
            margin: 0 auto;
        }

        .search-wrapper input {
            width: 100%;
            padding: 0.8rem var(--spacing-md);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.9);
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .search-wrapper input:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.3);
            background: rgba(255, 255, 255, 1);
        }

        /* Footer Styles */
        .footer {
            background: var(--gradient-primary);
            color: white;
            padding: var(--spacing-2xl) 0 var(--spacing-lg);
            margin-top: var(--spacing-2xl);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-lg);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
        }

        .footer-section h3 {
            font-family: var(--font-primary);
            font-size: 1.3rem;
            margin-bottom: var(--spacing-md);
            color: var(--accent-color);
        }

        .footer-section p,
        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            line-height: 1.6;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--accent-color);
        }

        .footer-bottom {
            text-align: center;
            padding-top: var(--spacing-lg);
            margin-top: var(--spacing-lg);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(44, 24, 16, 0.6);
            backdrop-filter: blur(10px);
            padding: var(--spacing-sm);
        }

        .modal-content {
            background-color: var(--background-primary);
            margin: 2% auto;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 450px;
            height: auto;
            max-height: 85vh;
            overflow: hidden;
            box-shadow: 0 32px 80px var(--shadow-heavy);
            animation: modalSlideIn 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 1px solid var(--border-color);
        }



        /* No Results Message */
        .no-results {
            text-align: center;
            padding: var(--spacing-2xl) var(--spacing-md);
            color: var(--text-secondary);
            display: none;
        }

        .no-results h3 {
            font-size: 1.3rem;
            margin-bottom: var(--spacing-sm);
            color: var(--primary-color);
        }

        .no-results p {
            font-size: 1rem;
            opacity: 0.8;
        }

        /* Login styles removed - katalog hanya untuk menampilkan produk */

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Sub Category Styles - Removed duplicate selectors */

        #subCategoryTitle {
            color: var(--primary-color);
            font-family: var(--font-primary);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: var(--spacing-lg);
            text-align: center;
            position: relative;
        }

        /* Removed - consolidated above */

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-60px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .close {
            color: var(--primary-color);
            position: absolute;
            right: var(--spacing-lg);
            top: var(--spacing-lg);
            font-size: 2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--background-secondary);
            border: 2px solid var(--border-color);
            box-shadow: 0 4px 12px rgba(44, 24, 16, 0.15);
            z-index: 1000;
        }

        .close:hover,
        .close:focus {
            color: white;
            background: var(--accent-color);
            transform: rotate(90deg) scale(1.1);
            border-color: var(--accent-color);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        }

        @media (max-width: 1024px) and (min-width: 769px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.2rem;
            }

            .product-card {
                height: 450px;
            }

            .product-image {
                height: 180px;
            }

            .product-info {
                padding: var(--spacing-md);
            }

            .product-name {
                font-size: 1.1rem;
            }

            .product-description {
                font-size: 0.85rem;
            }
        }

        /* Consolidated Mobile Responsive Styles */
        @media (max-width: 768px) {
            /* Improve mobile viewport */
            body {
                overflow-x: hidden;
            }
            
            /* Header and Typography */
            .header {
                padding: var(--spacing-sm) 0;
            }
            
            .header h1 {
                font-size: 1.8rem;
                line-height: 1.2;
            }

            .section-title h2 {
                font-size: 1.8rem;
                line-height: 1.3;
            }

            .hero-title {
                font-size: 2.2rem;
                line-height: 1.2;
                margin-bottom: var(--spacing-sm);
            }

            .hero-title::before,
            .hero-title::after {
                display: none;
            }

            .hero-subtitle {
                font-size: 1rem;
                padding: 0 var(--spacing-md);
                line-height: 1.4;
            }

            .hero-tagline {
                font-size: 0.85rem;
                letter-spacing: 1px;
                margin-bottom: var(--spacing-md);
            }

            .nav-brand .brand-text {
                font-size: 1.1rem;
            }
            
            /* Improve navigation */
            .nav-container {
                padding: var(--spacing-sm) var(--spacing-md);
            }
            
            .nav-actions {
                gap: var(--spacing-sm);
            }

            /* Layout and Grid */
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: var(--spacing-md);
            }

            .stats {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: var(--spacing-md);
            }

            /* Footer Mobile Improvements */
            .footer {
                padding: var(--spacing-xl) 0 var(--spacing-md);
                margin-top: var(--spacing-xl);
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: var(--spacing-md);
                text-align: center;
                padding: 0 var(--spacing-md);
            }

            .footer-section h3 {
                font-size: 1.1rem;
                margin-bottom: var(--spacing-sm);
            }

            .footer-section p,
            .footer-section a {
                font-size: 0.9rem;
                line-height: 1.5;
            }

            .footer-bottom {
                padding-top: var(--spacing-md);
                margin-top: var(--spacing-md);
                font-size: 0.8rem;
            }

            /* Product Cards */
            .product-card {
                height: 430px;
            }

            .product-image {
                height: 160px;
            }

            .product-info {
                padding: 0.8rem;
            }

            .product-name {
                font-size: 1rem;
                -webkit-line-clamp: 2;
                line-clamp: 2;
                margin-bottom: 0.4rem;
            }

            .product-description {
                font-size: 0.8rem;
                -webkit-line-clamp: 2;
                line-clamp: 2;
                margin-bottom: var(--spacing-sm);
            }

            .product-price {
                font-size: 1.1rem;
                margin-bottom: var(--spacing-sm);
            }

            /* Container and Layout */
            .container {
                padding: 0 var(--spacing-md);
            }

            .stat-number {
                font-size: 2rem;
            }

            /* Category Filters */
            .category-filters {
                gap: var(--spacing-sm);
                margin: var(--spacing-md) 0;
            }

            .category-btn {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
            }

            /* Search Components */
            .search-container {
                top: 70px;
                padding: var(--spacing-sm) var(--spacing-md);
                width: 90% !important;
                max-width: 350px !important;
                margin: 0 auto !important;
            }

            .search-wrapper {
                max-width: 300px !important;
            }

            .search-wrapper input {
                padding: 0.7rem 0.8rem;
                font-size: 0.85rem;
            }

            /* Modal Styles */
            .modal {
                padding: var(--spacing-xs);
            }

            .modal-content {
                width: 95%;
                margin: 5% auto;
                max-height: 90vh;
                border-radius: var(--spacing-sm);
            }

            .login-modal-content {
                margin: 15% auto;
                width: 95%;
                padding: var(--spacing-xl);
            }

            /* Touch-friendly improvements */
            .category-btn,
            .btn {
                min-height: 44px;
                touch-action: manipulation;
            }

            .close {
                min-width: 44px;
                min-height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Improve text readability */
            .product-card {
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            /* Better spacing for small screens */
            .hero {
                padding: var(--spacing-lg) 0;
            }

            .section {
                padding: var(--spacing-lg) 0;
            }

            /* Product Modal */
            #productModal {
                padding: 0.1rem;
            }

            #productModal .modal-content {
                width: 95% !important;
                max-width: 400px !important;
                margin: 2% auto !important;
            }

            #productModal .modal-layout {
                flex-direction: column !important;
                gap: 0.1rem !important;
                padding: 0.3rem !important;
            }

            #productModal .image-container {
                min-height: 250px !important;
                height: 250px !important;
                margin-bottom: 0.1rem !important;
            }

            #productModal .content-container {
                padding: 0.1rem 0 !important;
                margin: 0 !important;
            }

            #productModal .content-container h3 {
                margin: 0.1rem 0 !important;
                font-size: 1.1rem !important;
            }

            #productModal .content-container p {
                margin: 0.05rem 0 !important;
                line-height: 1.2 !important;
            }

            #productModal .button-container {
                flex-direction: column !important;
                gap: 0.1rem !important;
                margin-top: 0.1rem !important;
            }

            #productModal .button-container button {
                padding: 0.4rem 0.7rem !important;
                font-size: 0.75rem !important;
                border-radius: 10px !important;
                margin: 0 !important;
            }
        }

            /* Mobile Kecil - Lebih Rapat */
            @media (max-width: 480px) {
                #productModal {
                    padding: 0.05rem;
                }

                #productModal .modal-content {
                    width: 98% !important;
                    max-width: 350px !important;
                    margin: 1% auto !important;
                }

                #productModal .modal-layout {
                    padding: 0.25rem !important;
                    gap: 0.05rem !important;
                }

                #productModal .image-container {
                    min-height: 200px !important;
                    height: 200px !important;
                    margin-bottom: 0.05rem !important;
                }

                #productModal .content-container {
                    padding: 0.05rem 0 !important;
                }

                #productModal .content-container h3 {
                    margin: 0.05rem 0 !important;
                    font-size: 1rem !important;
                }

                #productModal .content-container p {
                    margin: 0.02rem 0 !important;
                    font-size: 0.85rem !important;
                    line-height: 1.1 !important;
                }

                #productModal .button-container {
                    gap: 0.05rem !important;
                    margin-top: 0.05rem !important;
                }

                #productModal .button-container button {
                    padding: 0.35rem 0.6rem !important;
                    font-size: 0.65rem !important;
                }
            }

            /* Extra Small Mobile Devices */
            @media (max-width: 480px) {
                .hero-title {
                    font-size: 1.8rem;
                }

                .products-grid {
                    grid-template-columns: 1fr;
                    gap: var(--spacing-sm);
                }

                .product-card {
                    height: 380px;
                    margin: 0 auto;
                    max-width: 280px;
                }

                .nav-container {
                    padding: var(--spacing-xs) var(--spacing-sm);
                }

                .container {
                    padding: 0 var(--spacing-sm);
                }

                .footer-content {
                    padding: 0 var(--spacing-sm);
                }

                .search-container {
                    width: 95% !important;
                    padding: var(--spacing-xs) var(--spacing-sm);
                }

                .category-filters {
                    flex-wrap: wrap;
                    justify-content: center;
                }

                .stats {
                    grid-template-columns: 1fr;
                    gap: var(--spacing-sm);
                }
            }

            /* Desktop - Layout Horizontal */
            @media (min-width: 769px) {
                #productModal .modal-content {
                    width: 80% !important;
                    max-width: 500px !important;
                }

                #productModal .modal-layout {
                    flex-direction: row !important;
                    gap: 1rem !important;
                    padding: 1rem !important;
                }

                #productModal .image-container {
                    flex: 1 !important;
                    min-height: 300px !important;
                    height: 300px !important;
                }

                #productModal .content-container {
                    flex: 1 !important;
                    padding: 0.5rem !important;
                }

                #productModal .button-container {
                    flex-direction: row !important;
                    gap: 0.5rem !important;
                    justify-content: center !important;
                }

                #productModal .button-container button {
                    padding: 0.7rem 1.2rem !important;
                    font-size: 0.9rem !important;
                }
            }
    </style>
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}",
        "description": "{{ App\Models\Setting::get('website_description', 'Discover the latest fashion trends and styles in our comprehensive e-catalog.') }}",
        "url": "{{ url('/') }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": "{{ url('/') }}?search={search_term_string}"
            },
            "query-input": "required name=search_term_string"
        },
        "publisher": {
            "@type": "Organization",
            "name": "{{ App\Models\Setting::get('website_title', 'Fashion E-Catalog') }}",
            "url": "{{ url('/') }}"
        }
    }
    </script>
    
    @if(isset($products) && $products->count() > 0)
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ItemList",
        "name": "Fashion Products",
        "description": "Latest fashion products and trends",
        "numberOfItems": {{ $products->count() }},
        "itemListElement": [
            @foreach($products as $index => $product)
            {
                "@type": "ListItem",
                "position": {{ $index + 1 }},
                "item": {
                    "@type": "Product",
                    "name": {!! json_encode($product->name) !!},
                    "description": {!! json_encode($product->description ?? '') !!},
                    "image": "{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('images/placeholder.jpg') }}",
                    "url": "{{ url('/product/' . $product->id) }}",
                    "brand": {
                        "@type": "Brand",
                        "name": {!! json_encode(App\Models\Setting::get('website_title', 'Fashion E-Catalog')) !!}
                    },
                    "category": {!! json_encode($product->category ? $product->category->name : 'Fashion') !!},
                    "offers": {
                        "@type": "Offer",
                        "price": "{{ $product->price }}",
                        "priceCurrency": "IDR",
                        "availability": "https://schema.org/InStock",
                        "url": "{{ url('/product/' . $product->id) }}"
                    }
                }
            }@if(!$loop->last),@endif
            @endforeach
        ]
    }
    </script>
    @endif
    
    @if(isset($categories) && $categories->count() > 0)
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": "{{ url('/') }}"
            }
            @foreach($categories as $index => $category)
            ,{
                "@type": "ListItem",
                "position": {{ $index + 2 }},
                "name": {!! json_encode($category->name) !!},
                "item": "{{ url('/category/' . $category->id) }}"
            }
            @endforeach
        ]
    }
    </script>
    @endif
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="nav-brand">
                @php
                    $storeIcon = App\Models\Setting::get('store_icon');
                @endphp
                
                @if($storeIcon)
                    <div class="brand-icon">
                        <img src="{{ asset($storeIcon) }}" alt="Store Icon" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                    </div>
                @else
                    <div class="brand-icon">
                        <div class="icon-inner"></div>
                    </div>
                @endif
                <span class="brand-text">{{ App\Models\Setting::get('header_text', 'Fashion E-Catalog') }}</span>
            </a>
            <div class="nav-actions">
                <!-- Katalog hanya untuk menampilkan produk -->
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        @php
            $backgroundImage = App\Models\Setting::get('background_image');
        @endphp
        <div class="hero-bg" id="hero-background" style="
            @if($sliderImages->count() > 0)
                background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ asset('storage/' . $sliderImages->first()->image_path) }}');
            @elseif($backgroundImage)
                background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ asset('storage/' . $backgroundImage) }}');
            @else
                background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('');
            @endif
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transition: background-image 1s ease-in-out;
        "></div>
        <div class="hero-content">
            <div class="hero-tagline">{{ App\Models\Setting::get('hero_tagline', 'Temukan Gaya Anda') }}</div>
            <h1 class="hero-title">{{ App\Models\Setting::get('hero_text', 'Katalog Fashion') }}</h1>
            <p class="hero-subtitle">{{ App\Models\Setting::get('hero_subtitle', '"Dimana Setiap Benang Menceritakan Kisah, dan Setiap Kisah Memiliki Arti"') }}</p>
            
            <!-- Search Bar -->
            <div id="searchContainer" class="search-container">
                <div class="search-wrapper">
                    <input type="text" id="searchInput" placeholder="Cari produk..." onkeyup="searchProducts()">
                </div>
            </div>
        </div>
    </section>





    <main class="container">
        <!-- Categories Section -->
        <section class="section">
            <div class="section-title">
                <h2>Kategori</h2>
                <p>Pilih kategori produk yang Anda inginkan</p>
            </div>
            
            <div class="category-grid">
                <div class="category-card active" onclick="filterProducts('new', event)" data-category-id="new">
                    <div class="category-icon">✨</div>
                    <div class="category-name">New Item</div>
                    <div class="category-description">Produk terbaru dalam 3 hari terakhir</div>
                </div>
                
                @foreach($categories as $category)
                <div class="category-card" onclick="filterProducts('{{ $category->id }}', event)" data-category-id="{{ $category->id }}">
                    <div class="category-icon">{!! $category->icon !!}</div>
                    <div class="category-name">{{ $category->name }}</div>
                    <div class="category-description">{{ $category->description }}</div>
                </div>
                @endforeach
            </div>
            
            <!-- Subcategory Filter -->
            <div class="subcategory-section" id="subcategorySection" style="display: none;">
                <div class="section-title">
                    <h3>Sub Kategori</h3>
                    <p>Pilih sub kategori untuk filter lebih spesifik</p>
                </div>
                <div class="subcategory-grid" id="subcategoryGrid">
                    <!-- Subcategories will be loaded here dynamically -->
                </div>
            </div>
            
            <!-- Filters Section -->
            <div class="filters-section">
                <div class="filter-group">
                    <label for="sortPrice">Urutkan Harga:</label>
                    <select id="sortPrice" onchange="sortProducts(this.value)">
                        <option value="">-- Pilih --</option>
                        <option value="low-high">Harga Terendah</option>
                        <option value="high-low">Harga Tertinggi</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortName">Urutkan Nama:</label>
                    <select id="sortName" onchange="sortProducts(this.value)">
                        <option value="">-- Pilih --</option>
                        <option value="a-z">A - Z</option>
                        <option value="z-a">Z - A</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortDate">Urutkan Tanggal:</label>
                    <select id="sortDate" onchange="sortProducts(this.value)">
                        <option value="">-- Pilih --</option>
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                </div>
            </div>
        </section>

        <!-- All Products Section -->
        <section class="section">
            <div class="section-title">
                <h2>All Products</h2>
                <p>Browse our complete collection</p>
            </div>

            @if($products->count() > 0)
                <div class="products-grid">
                    @foreach($products as $product)
                    <div class="product-card" data-category="{{ strtolower($product->category) }}" data-product-id="{{ $product->id }}" onclick="showProductDetails(this.dataset.productId)">
                        <div class="product-image">
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" 
                                     alt="{{ $product->name }}" 
                                     loading="lazy"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                     onload="this.style.opacity='1';"
                                     style="opacity: 0; transition: opacity 0.3s ease;">
                                <div class="no-image" style="display: none;">📷 Image Not Available</div>
                            @else
                                <div class="no-image">📷 No Image</div>
                            @endif
                        </div>

                        <div class="product-info">
                            <div class="product-category">{{ $product->category }}@if($product->sub_category) - {{ $product->sub_category }}@endif</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">Rp. {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="product-description">{{ Str::limit($product->description, 100) }}</div>

                            @if($product->tags && count($product->tags) > 0)
                            <div class="product-tags">
                                @foreach(array_slice($product->tags, 0, 3) as $tag)
                                    <span class="tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="no-products">
                    <h3>No Products Available</h3>
                    <p>Check back later for new arrivals!</p>
                </div>
            @endif
        </section>

        <!-- No Search Results Message -->
        <div id="noResults" class="no-results">
            <h3>Produk yang Anda cari tidak ditemukan</h3>
            <p>Coba gunakan kata kunci yang berbeda atau lihat semua produk kami.</p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>{{ $settings['header_text'] }}</h3>
                <p>{{ $settings['footer_text'] }}</p>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>Telepon: {{ $settings['contact_phone'] }}</p>
                <p>Email: {{ $settings['contact_email'] }}</p>
                <p>Alamat: {{ $settings['contact_address'] }}</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Fashion E-Catalog. Semua hak dilindungi undang-undang.</p>
        </div>
    </footer>



    <!-- Product Details Modal -->
    <div id="productModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000;">
        <div class="modal-container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; max-width: 700px; width: 90%; border-radius: 15px; overflow: hidden; max-height: 90vh; overflow-y: auto;">
            <span onclick="closeModal()" style="position: absolute; top: 15px; right: 20px; font-size: 28px; font-weight: bold; color: #666; cursor: pointer; z-index: 1001; background: rgba(255,255,255,0.9); width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,1)'; this.style.color='#333';" onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.color='#666';">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Login modal removed - admin login melalui URL khusus -->

    <script>
        let currentProduct = null;
        let lastScrollTop = 0;

        // Search functionality
        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            const noResults = document.getElementById('noResults');
            let hasResults = false;

            products.forEach(product => {
                const productName = product.querySelector('.product-name').textContent.toLowerCase();
                const productCategory = product.querySelector('.product-category').textContent.toLowerCase();
                const productDescription = product.querySelector('.product-description').textContent.toLowerCase();

                if (productName.includes(searchTerm) ||
                    productCategory.includes(searchTerm) ||
                    productDescription.includes(searchTerm)) {
                    product.style.display = 'block';
                    hasResults = true;
                } else {
                    product.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (searchTerm && !hasResults) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        // Scroll behavior for search bar
        window.addEventListener('scroll', function() {
            const searchContainer = document.getElementById('searchContainer');
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop && scrollTop > 200) {
                // Scrolling down
                searchContainer.classList.add('hidden');
            } else {
                // Scrolling up
                searchContainer.classList.remove('hidden');
            }

            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });

        function showProductDetails(productId) {
            // Validate productId
            if (!productId || isNaN(productId)) {
                showErrorMessage('Invalid product ID');
                return;
            }

            // Show loading state
            showLoadingModal();

            fetch(`/product/${productId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(product => {
                    if (!product) {
                        throw new Error('Product data is empty');
                    }
                    currentProduct = product;
                    const modal = document.getElementById('productModal');
                    const content = document.getElementById('modalContent');

                    let imageHtml = '';
                    if (product.images && product.images.length > 0) {
                        const mainImage = product.images.find(img => img.is_primary) || product.images[0];
                        imageHtml = `
                            <div class="image-gallery" style="width: 100%; max-width: 1000px; margin: 0 auto;">
                                <div class="main-image-container" style="position: relative; margin-bottom: 1rem;">
                                    <img id="mainImage" 
                                         src="/storage/${mainImage.image_path}" 
                                         alt="${mainImage.alt_text || product.name}" 
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                         onload="this.style.opacity='1'; this.nextElementSibling.style.display='none';"
                                         style="width: 100%; max-height: 500px; height: auto; object-fit: contain; border-radius: 8px; display: block; opacity: 0; transition: opacity 0.3s ease;">
                                    <div class="image-fallback" style="width: 100%; height: 300px; background: #f8f9fa; display: none; align-items: center; justify-content: center; color: #6c757d; font-size: 1rem; border-radius: 8px; border: 2px dashed #dee2e6;">📷 Image Not Available</div>
                                    ${mainImage.is_primary ? '<span class="primary-badge" style="position: absolute; top: 10px; left: 10px; background: #28a745; color: white; padding: 0.3rem 0.6rem; border-radius: 15px; font-size: 0.7rem; font-weight: 600;">Primary</span>' : ''}
                                </div>
                                ${product.images.length > 1 ? `
                                    <div class="image-thumbnails" style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                                        ${product.images.map((img, index) => `
                                            <img src="/storage/${img.image_path}" 
                                                 alt="${img.alt_text || product.name}" 
                                                 loading="lazy"
                                                 onclick="changeMainImageModal('${img.image_path}', '${img.alt_text || product.name}', ${img.is_primary})" 
                                                 onerror="this.style.display='none';"
                                                 onload="this.style.opacity='1';"
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px; cursor: pointer; border: 2px solid ${img.is_primary ? '#28a745' : '#ddd'}; transition: all 0.3s ease; opacity: 0;" 
                                                 onmouseover="this.style.borderColor='#007bff'" 
                                                 onmouseout="this.style.borderColor='${img.is_primary ? '#28a745' : '#ddd'}'">
                                        `).join('')}
                                    </div>
                                ` : ''}
                            </div>
                        `;
                    } else {
                        imageHtml = `<div style="width: 100%; height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 0.9rem; border-radius: 8px;">No Image Available</div>`;
                    }

                    const tagsHtml = product.tags && product.tags.length > 0
                         ? `<div style="margin: 0.8rem 0;"><strong style="color: var(--primary-color); font-weight: 600; font-size: 0.9rem;">Tags:</strong> ${product.tags.map(tag => `<span style="background: var(--background-tertiary); color: var(--secondary-color); padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.7rem; margin: 0 0.2rem; font-weight: 600; border: 1px solid var(--border-color);">${tag}</span>`).join('')}</div>`
                         : '';

                    const featuredBadge = product.featured
                        ? `<span style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #333; padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.7rem; font-weight: 600; margin-left: 0.5rem;">⭐ Featured</span>`
                        : '';

                    content.innerHTML = `
                         <div style="background: var(--gradient-primary); color: white; padding: 1.5rem; text-align: center;">
                             <h2 style="font-family: var(--font-primary); font-size: 1.6rem; margin-bottom: 0.5rem; font-weight: 600;">${product.name}${featuredBadge}</h2>
                             <p style="font-size: 1rem; opacity: 0.9; font-weight: 500;">${product.category}${product.sub_category ? ` - ${product.sub_category}` : ''}</p>
                             <div style="font-family: var(--font-primary); font-size: 1.4rem; font-weight: 700; margin-top: 0.5rem; color: var(--accent-color);">Rp. ${new Intl.NumberFormat('id-ID').format(product.price)}</div>
                         </div>
                        <div class="image-section" style="padding: 2rem; text-align: center; background: #f8f9fa;">
                             <div class="image-container" style="margin: 0 auto; width: 100%; max-width: 1000px;">
                                 ${imageHtml}
                             </div>
                         </div>
                        <div class="content-section" style="padding: 2rem; text-align: center; background: white;">
                            <div class="content-container" style="max-width: 500px; margin: 0 auto;">
                                <h3 style="color: #333; margin-bottom: 1rem; font-size: 1.4rem; font-weight: 600;">Deskripsi</h3>
                                <p style="color: #666; line-height: 1.6; font-size: 1.1rem; margin-bottom: 1.5rem; text-align: left;">${product.description}</p>
                                
                                <!-- Stock Information -->
                                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin: 1.5rem 0; border: 1px solid #e9ecef;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-weight: 600; color: #333; font-size: 1rem;">Stok Tersedia:</span>
                                        <span style="font-weight: 700; color: ${product.stock > 0 ? '#28a745' : '#dc3545'}; font-size: 1.1rem;">
                                            ${product.stock > 0 ? `${product.stock} unit` : 'Habis'}
                                        </span>
                                    </div>
                                    ${product.stock <= 5 && product.stock > 0 ? `<div style="color: #ffc107; font-size: 0.9rem; margin-top: 0.5rem; font-weight: 500;">⚠️ Stok terbatas!</div>` : ''}
                                </div>
                                
                                ${tagsHtml}
                                <div class="button-container" style="margin-top: 2rem; display: flex; justify-content: center;">
                                    <button id="whatsappBtn" style="background: #25D366; color: white; border: none; padding: 1rem 2rem; border-radius: 30px; cursor: pointer; font-size: 1.1rem; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);" onmouseover="this.style.background='#20b358'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#25D366'; this.style.transform='translateY(0)';">Hubungi Penjual</button>
                                </div>
                            </div>
                        </div>
                        <style>
                            @media (max-width: 768px) {
                                .modal-container {
                                    width: 95% !important;
                                    max-width: 95% !important;
                                    max-height: 95vh !important;
                                    margin: 0 !important;
                                }
                                .image-section {
                                    padding: 1rem !important;
                                }
                                .content-section {
                                    padding: 1.5rem !important;
                                }
                                .image-container {
                                    max-width: 100% !important;
                                }
                                .image-container img {
                                     max-width: 100% !important;
                                     max-height: 300px !important;
                                     width: auto !important;
                                 }
                                .content-container h3 {
                                    font-size: 1.2rem !important;
                                }
                                .content-container p {
                                    font-size: 1rem !important;
                                }
                                #whatsappBtn {
                                    font-size: 1rem !important;
                                    padding: 0.9rem 1.8rem !important;
                                    width: 100% !important;
                                    max-width: 300px !important;
                                }
                            }
                            @media (max-width: 480px) {
                                .modal-container {
                                    width: 98% !important;
                                    max-width: 98% !important;
                                    border-radius: 10px !important;
                                }
                                .image-section {
                                    padding: 0.5rem !important;
                                }
                                .content-section {
                                    padding: 1rem !important;
                                }
                                .image-container img {
                                     max-height: 250px !important;
                                 }
                                .content-container h3 {
                                    font-size: 1.1rem !important;
                                }
                                .content-container p {
                                    font-size: 0.9rem !important;
                                }
                            }
                        </style>
                    `;

                    // Setup WhatsApp button
                    const whatsappBtn = document.getElementById('whatsappBtn');
                    whatsappBtn.onclick = function() {
                        const message = `Halo saya tertarik dengan "${product.name}"`;
                        const whatsappUrl = `https://wa.me/6281375307821?text=${encodeURIComponent(message)}`;
                        window.open(whatsappUrl, '_blank');
                    };

                    modal.style.display = 'block';
                })
                .catch(error => {
                    console.error('Error fetching product details:', error);
                    hideLoadingModal();
                    showErrorMessage('Gagal memuat detail produk. Silakan coba lagi.');
                });
        }

        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        // Login functions removed - admin login melalui URL khusus



        // Global variables for current filters
        let currentCategoryId = 'all';
        let currentSubcategoryId = null;

        // Category Filter Functions
        function filterProducts(categoryId, sourceEvent = null) {
            currentCategoryId = categoryId;
            currentSubcategoryId = null;

            // Update active state for category cards
            if (sourceEvent && (sourceEvent.target.classList.contains('category-card') || sourceEvent.target.closest('.category-card'))) {
                const buttons = document.querySelectorAll('.category-card');
                buttons.forEach(btn => btn.classList.remove('active'));
                const targetCard = sourceEvent.target.classList.contains('category-card') ? sourceEvent.target : sourceEvent.target.closest('.category-card');
                targetCard.classList.add('active');
            }

            // Clear search input when filtering by category
            document.getElementById('searchInput').value = '';

            // Load subcategories if category is not 'all' or 'new'
            if (categoryId !== 'all' && categoryId !== 'new') {
                loadSubcategories(categoryId);
            } else {
                hideSubcategories();
            }

            // Apply filter
            applyProductFilter();
        }

        // Load subcategories for selected category
        function loadSubcategories(categoryId) {
            // Validate categoryId
            if (!categoryId || isNaN(categoryId)) {
                console.error('Invalid category ID');
                hideSubcategories();
                return;
            }

            // Show loading state for subcategories
            showSubcategoryLoading();

            fetch(`/subcategories/${categoryId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(subcategories => {
                    hideSubcategoryLoading();
                    const subcategoryGrid = document.getElementById('subcategoryGrid');
                    const subcategorySection = document.getElementById('subcategorySection');
                    
                    if (subcategories.length > 0) {
                        // Build subcategory cards
                        let subcategoryHTML = `
                            <div class="subcategory-card active" onclick="filterBySubcategory(null, event)" data-subcategory-id="all">
                                <div class="subcategory-name">Semua Sub Kategori</div>
                                <div class="subcategory-description">Tampilkan semua produk dalam kategori ini</div>
                            </div>
                        `;
                        
                        subcategories.forEach(subcategory => {
                            subcategoryHTML += `
                                <div class="subcategory-card" onclick="filterBySubcategory(${subcategory.id}, event)" data-subcategory-id="${subcategory.id}">
                                    <div class="subcategory-name">${subcategory.name}</div>
                                    <div class="subcategory-description">${subcategory.description || ''}</div>
                                </div>
                            `;
                        });
                        
                        subcategoryGrid.innerHTML = subcategoryHTML;
                        subcategorySection.style.display = 'block';
                    } else {
                        hideSubcategories();
                    }
                })
                .catch(error => {
                    console.error('Error loading subcategories:', error);
                    hideSubcategoryLoading();
                    hideSubcategories();
                    showErrorMessage('Gagal memuat sub kategori.');
                });
        }

        // Hide subcategories section
        function hideSubcategories() {
            document.getElementById('subcategorySection').style.display = 'none';
        }

        // Filter by subcategory
        function filterBySubcategory(subcategoryId, sourceEvent = null) {
            currentSubcategoryId = subcategoryId;

            // Update active state for subcategory cards
            if (sourceEvent) {
                const buttons = document.querySelectorAll('.subcategory-card');
                buttons.forEach(btn => btn.classList.remove('active'));
                const targetCard = sourceEvent.target.classList.contains('subcategory-card') ? sourceEvent.target : sourceEvent.target.closest('.subcategory-card');
                targetCard.classList.add('active');
            }

            // Apply filter
            applyProductFilter();
        }

        // Apply product filter based on current category and subcategory
        function applyProductFilter() {
            // Show loading state
            showProductsLoading();

            // Use AJAX to get filtered products from server
            const params = new URLSearchParams();
            params.append('category_id', currentCategoryId);
            if (currentSubcategoryId) {
                params.append('subcategory_id', currentSubcategoryId);
            }

            fetch(`/filter-products?${params.toString()}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(products => {
                    hideProductsLoading();
                    if (!Array.isArray(products)) {
                        throw new Error('Invalid response format');
                    }
                    updateProductDisplay(products);
                })
                .catch(error => {
                    console.error('Error filtering products:', error);
                    hideProductsLoading();
                    showErrorMessage('Gagal memuat produk. Silakan coba lagi.');
                });
        }

        // Update product display with filtered results
        function updateProductDisplay(products) {
            const productGrid = document.querySelector('.product-grid');
            const noResults = document.getElementById('noResults');
            
            if (products.length === 0) {
                productGrid.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            
            let productHTML = '';
            products.forEach(product => {
                const imageUrl = product.images && product.images.length > 0 
                    ? `/storage/${product.images[0].image_path}` 
                    : '/images/no-image.jpg';
                    
                productHTML += `
                    <div class="product-card" data-category="${product.category}" onclick="openModal(${product.id})">
                        <div class="product-image">
                            <img src="${imageUrl}" alt="${product.name}" onerror="this.src='/images/no-image.jpg'">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">${product.name}</h3>
                            <p class="product-category">${product.sub_category || product.category}</p>
                            <p class="product-price">Rp ${parseInt(product.price).toLocaleString('id-ID')}</p>
                        </div>
                    </div>
                `;
            });
            
            productGrid.innerHTML = productHTML;
        }



        // Close modal when clicking outside
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Login modal event listeners removed - admin login melalui URL khusus

        // Function to change main image in modal
        function changeMainImageModal(imagePath, altText, isPrimary) {
            const mainImage = document.getElementById('mainImage');
            const primaryBadge = document.querySelector('.primary-badge');
            const imageFallback = document.querySelector('.image-fallback');
            
            if (mainImage) {
                // Reset image state
                mainImage.style.opacity = '0';
                mainImage.style.display = 'block';
                if (imageFallback) {
                    imageFallback.style.display = 'none';
                }
                
                // Set new image source
                mainImage.src = '/storage/' + imagePath;
                mainImage.alt = altText;
                
                // Handle image load success
                mainImage.onload = function() {
                    this.style.opacity = '1';
                    if (imageFallback) {
                        imageFallback.style.display = 'none';
                    }
                };
                
                // Handle image load error
                mainImage.onerror = function() {
                    this.style.display = 'none';
                    if (imageFallback) {
                        imageFallback.style.display = 'flex';
                    }
                };
                
                // Update primary badge
                if (primaryBadge) {
                    primaryBadge.style.display = isPrimary ? 'block' : 'none';
                }
            }
        }

        // New Category Filter Functions
        function filterByCategory(category) {
            const products = document.querySelectorAll('.product-card');
            const noResults = document.getElementById('noResults');
            const categoryButtons = document.querySelectorAll('.category-btn');
            let hasResults = false;

            // Update active button
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Clear search input and reset sorting
            document.getElementById('searchInput').value = '';
            document.getElementById('sortPrice').value = '';
            document.getElementById('sortName').value = '';
            document.getElementById('sortDate').value = '';

            // Filter products
            products.forEach(product => {
                const productCategory = product.getAttribute('data-category');
                const productName = product.querySelector('.product-name').textContent.toLowerCase();
                const productElement = product.querySelector('.product-category').textContent.toLowerCase();
                const isNewItem = isProductNew(product); // Check if product is new (created within last 30 days)

                let shouldShow = false;

                if (category === 'semua-produk') {
                    shouldShow = true;
                } else if (category === 'new-items') {
                    shouldShow = isNewItem;
                } else {
                    shouldShow = productCategory === category || 
                               productCategory.includes(category) ||
                               productElement.includes(category);
                }

                if (shouldShow) {
                    product.style.display = 'block';
                    hasResults = true;
                } else {
                    product.style.display = 'none';
                }
            });

            // Show/hide no results message
            noResults.style.display = hasResults ? 'none' : 'block';
        }

        // Check if product is new (created within last 30 days)
        function isProductNew(productElement) {
            // This would need to be implemented based on product creation date
            // Check if product has 'new' in tags
            const productInfo = productElement.querySelector('.product-info');
            const tags = productInfo.querySelector('.product-tags');
            
            if (tags) {
                const tagElements = tags.querySelectorAll('.tag');
                for (let tag of tagElements) {
                    if (tag.textContent.toLowerCase().includes('new') || 
                        tag.textContent.toLowerCase().includes('baru')) {
                        return true;
                    }
                }
            }
            
            return false;
        }

        // Sort Products Function
        function sortProducts(sortType) {
            const productsGrid = document.querySelector('.products-grid');
            const products = Array.from(document.querySelectorAll('.product-card:not([style*="display: none"])'));
            
            // Clear other sort selects
            if (event.target.id === 'sortPrice') {
                document.getElementById('sortName').value = '';
                document.getElementById('sortDate').value = '';
            } else if (event.target.id === 'sortName') {
                document.getElementById('sortPrice').value = '';
                document.getElementById('sortDate').value = '';
            } else if (event.target.id === 'sortDate') {
                document.getElementById('sortPrice').value = '';
                document.getElementById('sortName').value = '';
            }

            if (!sortType) return;

            products.sort((a, b) => {
                switch (sortType) {
                    case 'low-high':
                        const priceA = parseInt(a.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));
                        const priceB = parseInt(b.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));
                        return priceA - priceB;
                    
                    case 'high-low':
                        const priceA2 = parseInt(a.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));
                        const priceB2 = parseInt(b.querySelector('.product-price').textContent.replace(/[^0-9]/g, ''));
                        return priceB2 - priceA2;
                    
                    case 'a-z':
                        const nameA = a.querySelector('.product-name').textContent.toLowerCase();
                        const nameB = b.querySelector('.product-name').textContent.toLowerCase();
                        return nameA.localeCompare(nameB);
                    
                    case 'z-a':
                        const nameA2 = a.querySelector('.product-name').textContent.toLowerCase();
                        const nameB2 = b.querySelector('.product-name').textContent.toLowerCase();
                        return nameB2.localeCompare(nameA2);
                    
                    case 'newest':
                        // Sort by data-product-id (assuming higher ID = newer)
                        const idA = parseInt(a.getAttribute('data-product-id'));
                        const idB = parseInt(b.getAttribute('data-product-id'));
                        return idB - idA;
                    
                    case 'oldest':
                        const idA2 = parseInt(a.getAttribute('data-product-id'));
                        const idB2 = parseInt(b.getAttribute('data-product-id'));
                        return idA2 - idB2;
                    
                    default:
                        return 0;
                }
            });

            // Re-append sorted products to grid
            products.forEach(product => {
                productsGrid.appendChild(product);
            });
        }



        // Image Loading and Performance Functions
        function preloadCriticalImages() {
            // Preload first few product images for better performance
            const firstImages = document.querySelectorAll('.product-image img');
            const imagesToPreload = Array.from(firstImages).slice(0, 6); // Preload first 6 images
            
            imagesToPreload.forEach(img => {
                if (img.src && !img.complete) {
                    const preloadImg = new Image();
                    preloadImg.src = img.src;
                }
            });
        }
        
        function initLazyLoading() {
            // Enhanced lazy loading with Intersection Observer
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            if (img.dataset.src) {
                                img.src = img.dataset.src;
                                img.removeAttribute('data-src');
                            }
                            img.classList.remove('lazy');
                            observer.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '50px 0px',
                    threshold: 0.01
                });
                
                document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                    imageObserver.observe(img);
                });
            }
        }
        
        // Helper functions for loading states and error handling
        function showLoadingModal() {
            const modal = document.getElementById('productModal');
            const content = document.getElementById('modalContent');
            content.innerHTML = `
                <div style="display: flex; justify-content: center; align-items: center; height: 300px; flex-direction: column;">
                    <div class="loading-spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #5d4037; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite;"></div>
                    <p style="margin-top: 1rem; color: #666;">Memuat detail produk...</p>
                </div>
                <style>
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                </style>
            `;
            modal.style.display = 'block';
        }

        function hideLoadingModal() {
            // Modal will be updated with content or closed
        }

        function showProductsLoading() {
            const productGrid = document.querySelector('.product-grid');
            productGrid.innerHTML = `
                <div style="grid-column: 1 / -1; display: flex; justify-content: center; align-items: center; height: 200px; flex-direction: column;">
                    <div class="loading-spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #5d4037; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite;"></div>
                    <p style="margin-top: 1rem; color: #666;">Memuat produk...</p>
                </div>
            `;
        }

        function hideProductsLoading() {
            // Products will be updated with actual content
        }

        function showSubcategoryLoading() {
            const subcategoryGrid = document.getElementById('subcategoryGrid');
            subcategoryGrid.innerHTML = `
                <div style="grid-column: 1 / -1; display: flex; justify-content: center; align-items: center; height: 100px; flex-direction: column;">
                    <div class="loading-spinner" style="border: 3px solid #f3f3f3; border-top: 3px solid #5d4037; border-radius: 50%; width: 30px; height: 30px; animation: spin 1s linear infinite;"></div>
                    <p style="margin-top: 0.5rem; color: #666; font-size: 0.9rem;">Memuat sub kategori...</p>
                </div>
            `;
        }

        function hideSubcategoryLoading() {
            // Subcategories will be updated with actual content
        }

        function showErrorMessage(message) {
            // Create or update error notification
            let errorDiv = document.getElementById('errorNotification');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = 'errorNotification';
                errorDiv.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #dc3545;
                    color: white;
                    padding: 1rem 1.5rem;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    z-index: 10000;
                    max-width: 300px;
                    font-size: 0.9rem;
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                `;
                document.body.appendChild(errorDiv);
            }
            
            errorDiv.innerHTML = `
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span>${message}</span>
                    <button onclick="hideErrorMessage()" style="background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer; margin-left: 1rem;">&times;</button>
                </div>
            `;
            
            // Show notification
            setTimeout(() => {
                errorDiv.style.transform = 'translateX(0)';
            }, 100);
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                hideErrorMessage();
            }, 5000);
        }

        function hideErrorMessage() {
            const errorDiv = document.getElementById('errorNotification');
            if (errorDiv) {
                errorDiv.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (errorDiv.parentNode) {
                        errorDiv.parentNode.removeChild(errorDiv);
                    }
                }, 300);
            }
        }

        // Auto-sliding background functionality
        @if($sliderImages->count() > 1)
        const sliderImages = [
            @foreach($sliderImages as $slide)
                '{{ asset('storage/' . $slide->image_path) }}',
            @endforeach
        ];
        
        let currentSlideIndex = 0;
        const heroBackground = document.getElementById('hero-background');
        
        function changeBackgroundImage() {
            if (sliderImages.length > 1) {
                currentSlideIndex = (currentSlideIndex + 1) % sliderImages.length;
                const newImageUrl = sliderImages[currentSlideIndex];
                heroBackground.style.backgroundImage = `linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('${newImageUrl}')`;
            }
        }
        
        // Start auto-sliding every 5 seconds
        if (sliderImages.length > 1) {
            setInterval(changeBackgroundImage, 5000);
        }
        @endif
        
        // Initialize image loading optimizations
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize lazy loading
            initLazyLoading();
            
            // Preload critical images after a short delay
            setTimeout(() => {
                preloadCriticalImages();
            }, 100);
            
            // Add loading states to existing images
            document.querySelectorAll('.product-image img').forEach(img => {
                if (!img.complete) {
                    img.style.opacity = '0';
                    img.addEventListener('load', function() {
                        this.style.opacity = '1';
                    });
                }
            });
        });
    </script>
</body>
</html>

