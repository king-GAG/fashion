@extends('admin.layouts.app')

@section('title', 'Subcategories')

@section('page-title', 'Subcategories')

@section('top-bar-actions')
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
        Add New Subcategory
    </a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
@endsection

@section('content')
    <div class="content-card">
        @if($subcategories->isEmpty())
            <div class="text-center py-5">
                <p class="mb-3">No subcategories found.</p>
                <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
                    Add Your First Subcategory
                </a>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Order</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subcategories as $subcategory)
                            <tr>
                                <td>{{ $subcategory->sort_order }}</td>
                                <td>
                                    <span class="badge" style="background: #28a745; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem;">
                                        {{ $subcategory->category->name }}
                                    </span>
                                </td>
                                <td>{{ $subcategory->name }}</td>
                                <td>{{ Str::limit($subcategory->description, 50) }}</td>
                                <td>
                                    @if($subcategory->is_active)
                                        <span style="color: #28a745;">Active</span>
                                    @else
                                        <span style="color: #dc3545;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.subcategories.edit', $subcategory) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">Edit</a>
                                        <form action="{{ route('admin.subcategories.destroy', $subcategory) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subcategory?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection