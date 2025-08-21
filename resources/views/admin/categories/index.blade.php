@extends('admin.layouts.app')

@section('title', 'Categories')

@section('page-title', 'Categories')

@section('top-bar-actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        Add New Category
    </a>
    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
        Manage Subcategories
    </a>
@endsection

@section('content')
    <div class="content-card">
        @if($categories->isEmpty())
            <div class="text-center py-5">
                <p class="mb-3">No categories found.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    Add Your First Category
                </a>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Order</th>
                            <th style="width: 80px;">Icon</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Subcategories</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sortable-categories">
                        @foreach($categories as $category)
                            <tr data-id="{{ $category->id }}">
                                <td>
                                    <span class="handle" style="cursor: move;">{{ $category->sort_order }}</span>
                                    <input type="hidden" name="order" value="{{ $category->sort_order }}">
                                </td>
                                <td>
                                    @if($category->icon)
                                        <img src="{{ asset('storage/' . $category->icon) }}" alt="{{ $category->name }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <div style="width: 40px; height: 40px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #aaa;">📁</div>
                                    @endif
                                </td>
                                <td>{{ $category->name }}</td>
                                <td>{{ Str::limit($category->description, 50) }}</td>
                                <td>
                                    @if($category->subcategories->count() > 0)
                                        <span class="badge" style="background: #007bff; color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem;">
                                            {{ $category->subcategories->count() }} subcategories
                                        </span>
                                        <div style="margin-top: 4px; font-size: 0.8rem; color: #666;">
                                            @foreach($category->subcategories->take(3) as $subcategory)
                                                <span style="background: #f8f9fa; padding: 1px 6px; border-radius: 8px; margin-right: 4px;">{{ $subcategory->name }}</span>
                                            @endforeach
                                            @if($category->subcategories->count() > 3)
                                                <span style="color: #999;">+{{ $category->subcategories->count() - 3 }} more</span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #999; font-style: italic;">No subcategories</span>
                                    @endif
                                </td>
                                <td>
                                    @if($category->is_active)
                                        <span style="color: #28a745;">Active</span>
                                    @else
                                        <span style="color: #dc3545;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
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

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    $(function() {
        $("#sortable-categories").sortable({
            handle: ".handle",
            update: function(event, ui) {
                const categories = [];
                $("#sortable-categories tr").each(function(index) {
                    const id = $(this).data('id');
                    $(this).find('span.handle').text(index + 1);
                    $(this).find('input[name="order"]').val(index + 1);
                    categories.push({
                        id: id,
                        order: index + 1
                    });
                });
                
                // Send AJAX request to update order
                $.ajax({
                    url: '{{ route("admin.categories.update-order") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        categories: categories
                    },
                    success: function(response) {
                        console.log('Order updated successfully');
                    },
                    error: function(error) {
                        console.error('Error updating order:', error);
                    }
                });
            }
        });
    });
</script>
@endsection