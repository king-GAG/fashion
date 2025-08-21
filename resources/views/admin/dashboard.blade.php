@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('top-bar-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add New Product</a>
@endsection

@section('styles')
<style>
    .dashboard-welcome {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .dashboard-subtitle {
        color: #7f8c8d;
        font-size: 1rem;
        font-weight: 400;
    }

    .products-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #dee2e6;
    }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .products-table th,
        .products-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        .products-table th {
            background: var(--background-tertiary);
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .products-table tr:hover {
            background: var(--background-tertiary);
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
            box-shadow: var(--shadow-medium);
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
            border-radius: 8px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        
        .no-products {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-secondary);
        }
        
        .no-products h3 {
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
        
</style>
@endsection

@section('content')
    <div class="dashboard-welcome">
        <h1 class="dashboard-title">Products Management</h1>
        <p class="dashboard-subtitle">Manage your fashion catalog products</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
        
    <div class="products-container">
        @if($products->count() > 0)
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" class="product-image">
                            @elseif($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                            @else
                                <div style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 0.75rem;">No Image</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->tags && count($product->tags) > 0)
                                <br><small style="color: #6c757d;">{{ implode(', ', $product->tags) }}</small>
                            @endif
                        </td>
                        <td>{{ $product->category }}</td>
                        <td>{{ $product->sub_category ?? '-' }}</td>
                        <td><strong>Rp. {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                        <td>{{ $product->stock ?? 0 }}</td>
                        <td>
                            @if($product->featured)
                                <span class="badge badge-success">Featured</span>
                            @else
                                <span class="badge badge-secondary">Regular</span>
                            @endif
                        </td>
                        <td>{{ $product->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-secondary">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top: 2rem;">
                {{ $products->links() }}
            </div>
        @else
            <div class="no-products">
                <h3>No products found</h3>
                <p>Start by adding your first product to the catalog.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Add First Product</a>
            </div>
        @endif
    </div>
@endsection