<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Product Details</title>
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
            max-width: 1000px;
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
        
        .btn-danger {
            background: #dc3545;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .product-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .product-header {
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 50%, #DAA520 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .product-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .product-header .price {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 20px;
            margin: 0 0.25rem;
        }
        
        .badge-success {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .badge-category {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        
        .product-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            padding: 2rem;
        }
        
        .product-image {
            text-align: center;
        }
        
        .product-image img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .product-image .no-image {
            width: 100%;
            height: 400px;
            background: #f8f9fa;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 1.2rem;
            border: 2px dashed #dee2e6;
        }
        
        /* Image Gallery Styles */
        .image-gallery {
            width: 100%;
        }
        
        .main-image {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .main-image img {
            width: 100%;
            max-height: 500px;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .primary-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #28a745;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .image-thumbnails {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .thumbnail {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .thumbnail:hover {
            border-color: #8B4513;
            transform: scale(1.05);
        }
        
        .thumbnail.active {
            border-color: #28a745;
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.3);
        }
        
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }
        
        .thumb-primary {
            position: absolute;
            top: 2px;
            left: 2px;
            background: #28a745;
            color: white;
            padding: 1px 4px;
            border-radius: 8px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .product-details h3 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            border-bottom: 2px solid #8B4513;
            padding-bottom: 0.5rem;
        }
        
        .detail-item {
            margin-bottom: 1.5rem;
        }
        
        .detail-item label {
            display: block;
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .detail-item .value {
            color: #333;
            font-size: 1.1rem;
        }
        
        .description {
            line-height: 1.6;
            color: #555;
        }
        
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .tag {
            background: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.875rem;
        }
        
        .actions {
            background: #f8f9fa;
            padding: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .meta-info {
            background: #f8f9fa;
            padding: 1.5rem 2rem;
            border-top: 1px solid #dee2e6;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        /* Large Desktop (1200px+) */
        @media (min-width: 1200px) {
            .container {
                max-width: 1200px;
                padding: 0 3rem;
            }
            
            .product-content {
                gap: 4rem;
            }
            
            .product-header h1 {
                font-size: 3rem;
            }
        }
        
        /* Medium Desktop (992px - 1199px) */
        @media (max-width: 1199px) and (min-width: 992px) {
            .container {
                max-width: 1000px;
                padding: 0 2rem;
            }
            
            .product-content {
                gap: 3rem;
            }
        }
        
        /* Tablet (768px - 991px) */
        @media (max-width: 991px) and (min-width: 768px) {
            .container {
                padding: 0 1.5rem;
            }
            
            .navbar {
                padding: 1rem 1.5rem;
            }
            
            .navbar h1 {
                font-size: 1.3rem;
            }
            
            .product-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .product-header h1 {
                font-size: 2rem;
            }
            
            .product-header .price {
                font-size: 1.3rem;
            }
            
            .meta-info {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .actions {
                flex-direction: column;
                gap: 0.75rem;
            }
        }
        
        /* Large Mobile (576px - 767px) */
        @media (max-width: 767px) and (min-width: 576px) {
            .container {
                margin: 1rem auto;
                padding: 0 1rem;
            }
            
            .navbar {
                padding: 0.75rem 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .navbar h1 {
                font-size: 1.2rem;
            }
            
            .navbar-right {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.5rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .header h2 {
                font-size: 1.5rem;
            }
            
            .product-container {
                border-radius: 8px;
            }
            
            .product-header {
                padding: 1.5rem;
            }
            
            .product-header h1 {
                font-size: 1.8rem;
            }
            
            .product-header .price {
                font-size: 1.2rem;
            }
            
            .product-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1.5rem;
            }
            
            .product-image .no-image {
                height: 300px;
            }
            
            .detail-item {
                margin-bottom: 1rem;
            }
            
            .actions {
                padding: 1.5rem;
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .meta-info {
                grid-template-columns: 1fr;
                gap: 0.75rem;
                padding: 1rem 1.5rem;
            }
        }
        
        /* Small Mobile (up to 575px) */
        @media (max-width: 575px) {
            .container {
                margin: 0.5rem auto;
                padding: 0 0.75rem;
            }
            
            .navbar {
                padding: 0.5rem 0.75rem;
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .navbar h1 {
                font-size: 1.1rem;
            }
            
            .navbar-right {
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }
            
            .navbar-right a,
            .navbar-right button {
                width: 100%;
                text-align: center;
                padding: 0.5rem;
            }
            
            .header {
                margin-bottom: 1rem;
            }
            
            .header h2 {
                font-size: 1.3rem;
            }
            
            .btn {
                width: 100%;
                text-align: center;
                padding: 0.75rem;
            }
            
            .product-header {
                padding: 1rem;
            }
            
            .product-header h1 {
                font-size: 1.5rem;
                line-height: 1.2;
            }
            
            .product-header .price {
                font-size: 1.1rem;
            }
            
            .badge {
                display: block;
                margin: 0.25rem 0;
                text-align: center;
            }
            
            .product-content {
                padding: 1rem;
                gap: 1rem;
            }
            
            .product-details h3 {
                font-size: 1.2rem;
            }
            
            .product-image .no-image {
                height: 250px;
                font-size: 1rem;
            }
            
            .detail-item {
                margin-bottom: 0.75rem;
            }
            
            .detail-item label {
                font-size: 0.9rem;
            }
            
            .detail-item .value {
                font-size: 1rem;
            }
            
            .tags {
                gap: 0.25rem;
            }
            
            .tag {
                font-size: 0.8rem;
                padding: 0.2rem 0.5rem;
            }
            
            .actions {
                padding: 1rem;
                gap: 0.5rem;
            }
            
            .meta-info {
                padding: 1rem;
                font-size: 0.8rem;
                gap: 0.5rem;
            }
        }
        
        /* Extra Small Mobile (up to 375px) */
        @media (max-width: 375px) {
            .container {
                padding: 0 0.5rem;
            }
            
            .navbar {
                padding: 0.5rem;
            }
            
            .navbar h1 {
                font-size: 1rem;
            }
            
            .product-header h1 {
                font-size: 1.3rem;
            }
            
            .product-header .price {
                font-size: 1rem;
            }
            
            .product-content {
                padding: 0.75rem;
            }
            
            .product-image .no-image {
                height: 200px;
            }
            
            .actions {
                padding: 0.75rem;
            }
            
            .meta-info {
                padding: 0.75rem;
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
            <h2>Product Details</h2>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Back to Products</a>
        </div>
        
        <div class="product-container">
            <div class="product-header">
                <h1>{{ $product->name }}</h1>
                <div class="price">Rp. {{ number_format($product->price, 0, ',', '.') }}</div>
                <div>
                    @if($product->featured)
                        <span class="badge badge-success">⭐ Featured Product</span>
                    @endif
                    <span class="badge badge-category">{{ $product->category }}</span>
                    @if($product->sub_category)
                        <span class="badge badge-category">{{ $product->sub_category }}</span>
                    @endif
                </div>
            </div>
            
            <div class="product-content">
                <div class="product-image">
                    @if($product->images && $product->images->count() > 0)
                        <div class="image-gallery">
                            <div class="main-image">
                                @php $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                                <img id="mainImage" src="{{ asset('storage/' . $primaryImage->image_path) }}" alt="{{ $primaryImage->alt_text ?? $product->name }}">
                                @if($primaryImage->is_primary)
                                    <span class="primary-badge">PRIMARY</span>
                                @endif
                            </div>
                            @if($product->images->count() > 1)
                            <div class="image-thumbnails">
                                @foreach($product->images->sortBy('sort_order') as $index => $productImage)
                                <div class="thumbnail {{ $productImage->is_primary ? 'active' : '' }}" onclick="changeMainImage('{{ asset('storage/' . $productImage->image_path) }}', '{{ $productImage->alt_text ?? $product->name }}', {{ $productImage->is_primary ? 'true' : 'false' }}, this)">
                                    <img src="{{ asset('storage/' . $productImage->image_path) }}" alt="{{ $productImage->alt_text ?? $product->name }}">
                                    @if($productImage->is_primary)
                                        <span class="thumb-primary">PRIMARY</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    @elseif($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="no-image">
                            📷 No Image Available
                        </div>
                    @endif
                </div>
                
                <div class="product-details">
                    <h3>Product Information</h3>
                    
                    <div class="detail-item">
                        <label>Category:</label>
                        <div class="value">{{ $product->category }}</div>
                    </div>
                    
                    @if($product->sub_category)
                    <div class="detail-item">
                        <label>Sub Category:</label>
                        <div class="value">{{ $product->sub_category }}</div>
                    </div>
                    @endif
                    
                    <div class="detail-item">
                        <label>Price:</label>
                        <div class="value">Rp. {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                    
                    <div class="detail-item">
                        <label>Featured:</label>
                        <div class="value">
                            @if($product->featured)
                                <span style="color: #28a745; font-weight: 600;">✅ Yes</span>
                            @else
                                <span style="color: #6c757d;">❌ No</span>
                            @endif
                        </div>
                    </div>
                    
                    @if($product->tags && count($product->tags) > 0)
                    <div class="detail-item">
                        <label>Tags:</label>
                        <div class="tags">
                            @foreach($product->tags as $tag)
                                <span class="tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <div class="detail-item">
                        <label>Description:</label>
                        <div class="value description">{{ $product->description }}</div>
                    </div>
                </div>
            </div>
            
            <div class="actions">
                <a href="{{ route('admin.products.edit', $product) }}" class="btn">Edit Product</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
            
            <div class="meta-info">
                <div>
                    <strong>Created:</strong> {{ $product->created_at->format('F d, Y \\a\\t g:i A') }}
                </div>
                <div>
                    <strong>Last Updated:</strong> {{ $product->updated_at->format('F d, Y \\a\\t g:i A') }}
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function changeMainImage(imageSrc, altText, isPrimary, thumbnailElement) {
            const mainImage = document.getElementById('mainImage');
            const primaryBadge = document.querySelector('.primary-badge');
            
            // Update main image
            mainImage.src = imageSrc;
            mainImage.alt = altText;
            
            // Update primary badge visibility
            if (isPrimary) {
                if (!primaryBadge) {
                    const badge = document.createElement('span');
                    badge.className = 'primary-badge';
                    badge.textContent = 'PRIMARY';
                    document.querySelector('.main-image').appendChild(badge);
                } else {
                    primaryBadge.style.display = 'block';
                }
            } else {
                if (primaryBadge) {
                    primaryBadge.style.display = 'none';
                }
            }
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnailElement.classList.add('active');
        }
    </script>
</body>
</html>