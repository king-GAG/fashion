@extends('admin.layouts.app')

@section('title', 'Products Management')

@section('page-title', 'Products Management')

@section('top-bar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add New Product</a>
@endsection

@section('content')
<div class="content-card">
    <style>
            align-items: center;
            gap: 1rem;
        }
        
        .navbar-right a {
            color: var(--text-primary);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .navbar-right a:hover {
            background: var(--secondary-color);
            color: var(--accent-color);
        }
        
        .container {
            max-width: 1200px;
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
            color: var(--text-primary);
            font-size: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px var(--shadow-color);
        }
        
        .btn:hover {
            background: #4E342E;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px var(--shadow-color);
        }
        
        .btn-secondary {
            background: #6c757d;
            border: 1px solid var(--border-color);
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
        
        .products-table {
            width: 100%;
            background: var(--card-background);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px var(--shadow-color);
            border-collapse: collapse;
            border: 1px solid var(--border-color);
        }
        
        .products-table th,
        .products-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        .products-table th {
            background: var(--secondary-color);
            font-weight: 600;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-color);
        }
        
        .products-table tr:hover {
            background: var(--secondary-color);
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 12px;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
            border: 1px solid #d6d8db;
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .pagination a,
        .pagination span {
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            text-decoration: none;
            border-radius: 5px;
            color: var(--primary-color);
            border: 1px solid var(--border-color);
        }
        
        .pagination .active {
            background: var(--primary-color);
            color: white;
        }
        
        .pagination a:hover {
            background: var(--background-color);
        }
        
        .no-products {
            text-align: center;
            padding: 3rem;
            background: var(--card-background);
            border-radius: 10px;
            box-shadow: 0 5px 15px var(--shadow-color);
        }
        
        .no-products h3 {
            color: #6c757d;
            margin-bottom: 1rem;
        }

        /* Responsive Design */
        /* Desktop Large (1200px+) */
        @media (min-width: 1200px) {
            .container {
                max-width: 1400px;
                padding: 3rem;
            }
            
            .header {
                padding: 2rem 0;
            }
            
            .header h2 {
                font-size: 2.5rem;
            }
        }

        /* Desktop Medium (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .container {
                max-width: 1140px;
                padding: 2.5rem;
            }
        }

        /* Tablet (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .container {
                padding: 2rem 1.5rem;
            }

            .navbar {
                padding: 1.25rem 1.5rem;
            }

            .navbar h1 {
                font-size: 1.5rem;
            }

            .navbar-right {
                gap: 1rem;
            }

            .navbar-right a {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .header h2 {
                font-size: 1.8rem;
                text-align: center;
            }

            .products-table {
                font-size: 0.9rem;
            }

            .products-table th,
            .products-table td {
                padding: 0.75rem 0.5rem;
            }

            .btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }

            .btn-sm {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }

        /* Mobile Large (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            .container {
                padding: 1.5rem 1rem;
            }

            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .navbar h1 {
                font-size: 1.4rem;
            }

            .navbar-right {
                flex-direction: row;
                gap: 0.75rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .navbar-right a {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
                padding: 1.5rem 0;
            }

            .header h2 {
                font-size: 1.6rem;
                text-align: center;
            }

            .products-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                border-radius: 12px;
            }

            .products-table thead,
            .products-table tbody,
            .products-table th,
            .products-table td,
            .products-table tr {
                display: block;
            }

            .products-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .products-table tr {
                border: 1px solid var(--border-color);
                margin-bottom: 1rem;
                padding: 1rem;
                border-radius: 8px;
                background: var(--card-background);
                box-shadow: 0 2px 8px var(--shadow-color);
            }

            .products-table td {
                border: none;
                position: relative;
                padding: 0.5rem 0;
                padding-left: 40%;
                white-space: normal;
                text-align: left;
            }

            .products-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 35%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: var(--text-secondary);
            }

            .actions {
                flex-direction: row;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .btn {
                padding: 0.6rem 1.2rem;
                font-size: 0.85rem;
            }

            .btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }
        }

        /* Mobile Small (up to 575px) */
        @media (max-width: 575px) {
            .container {
                padding: 1rem 0.75rem;
            }

            .navbar {
                padding: 0.75rem;
                flex-direction: column;
                gap: 0.75rem;
            }

            .navbar h1 {
                font-size: 1.2rem;
            }

            .navbar-right {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }

            .navbar-right a {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
                width: 100%;
                text-align: center;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
                padding: 1rem 0;
            }

            .header h2 {
                font-size: 1.4rem;
                text-align: center;
            }

            .products-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                border-radius: 8px;
                margin: 0 -0.75rem;
            }

            .products-table thead,
            .products-table tbody,
            .products-table th,
            .products-table td,
            .products-table tr {
                display: block;
            }

            .products-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .products-table tr {
                border: 1px solid var(--border-color);
                margin-bottom: 1rem;
                padding: 1rem 0.75rem;
                border-radius: 8px;
                background: var(--card-background);
                box-shadow: 0 2px 8px var(--shadow-color);
            }

            .products-table td {
                border: none;
                position: relative;
                padding: 0.4rem 0;
                padding-left: 35%;
                white-space: normal;
                text-align: left;
                font-size: 0.85rem;
            }

            .products-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 30%;
                padding-right: 8px;
                white-space: nowrap;
                font-weight: bold;
                color: var(--text-secondary);
                font-size: 0.75rem;
            }

            .product-image {
                width: 40px;
                height: 40px;
            }

            .actions {
                flex-direction: column;
                gap: 0.4rem;
                align-items: stretch;
            }

            .btn {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
                width: 100%;
                justify-content: center;
            }

            .btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.7rem;
                width: 100%;
            }

            .badge {
                padding: 0.3rem 0.6rem;
                font-size: 0.65rem;
            }

            .no-products {
                padding: 2rem 1rem;
                margin: 0 -0.75rem;
            }

            .no-products h3 {
                font-size: 1.2rem;
            }

            .pagination {
                flex-direction: column;
                gap: 0.5rem;
                align-items: center;
            }

            .pagination a {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }

        /* Extra Small Mobile (up to 375px) */
        @media (max-width: 375px) {
            .container {
                padding: 0.75rem 0.5rem;
            }

            .header h2 {
                font-size: 1.2rem;
            }

            .products-table tr {
                padding: 0.75rem 0.5rem;
            }

            .products-table td {
                font-size: 0.8rem;
                padding-left: 40%;
            }

            .products-table td:before {
                width: 35%;
                font-size: 0.7rem;
            }

            .product-image {
                width: 35px;
                height: 35px;
            }

            .btn {
                font-size: 0.75rem;
            }

            .btn-sm {
                font-size: 0.65rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Fashion E-Catalog Admin</h1>
        <div class="navbar-right">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('home') }}" target="_blank">View Website</a>
            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: var(--text-primary); cursor: pointer; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.background='var(--secondary-color)'; this.style.color='var(--accent-color)'" onmouseout="this.style.background='none'; this.style.color='var(--text-primary)'">Logout</button>
            </form>
        </div>
    </nav>
    
    <div class="container">
        <div class="header">
            <h2>Products Management</h2>
            <a href="{{ route('admin.products.create') }}" class="btn">Add New Product</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if($products->count() > 0)
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Price</th>
                        <th>Featured</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td data-label="Image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                            @else
                                <div style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 0.75rem;">No Image</div>
                            @endif
                        </td>
                        <td data-label="Name">
                            <strong>{{ $product->name }}</strong>
                            @if($product->tags && count($product->tags) > 0)
                                <br><small style="color: #6c757d;">{{ implode(', ', $product->tags) }}</small>
                            @endif
                        </td>
                        <td data-label="Category">{{ $product->category }}</td>
                        <td data-label="Sub Category">{{ $product->sub_category ?? '-' }}</td>
                        <td data-label="Price"><strong>Rp. {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                        <td data-label="Featured">
                            @if($product->featured)
                                <span class="badge badge-success">Featured</span>
                            @else
                                <span class="badge badge-secondary">Regular</span>
                            @endif
                        </td>
                        <td data-label="Created">{{ $product->created_at->format('M d, Y') }}</td>
                        <td data-label="Actions">
                            <div class="actions">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-secondary">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="pagination">
                {{ $products->links() }}
            </div>
        @else
            <div class="no-products">
                <h3>No products found</h3>
                <p>Start by adding your first product to the catalog.</p>
                <a href="{{ route('admin.products.create') }}" class="btn" style="margin-top: 1rem;">Add First Product</a>
            </div>
        @endif
    </div>
</div>
@endsection