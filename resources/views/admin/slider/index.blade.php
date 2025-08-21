@extends('admin.layouts.app')

@section('title', 'Slider Images')

@section('page-title', 'Slider Images')

@section('top-bar-actions')
    <a href="{{ route('admin.slider.create') }}" class="btn btn-primary">
        Add New Slider Image
    </a>
    <a href="{{ route('admin.slider.bulk-upload') }}" class="btn btn-secondary" style="margin-left: 10px;">
        Bulk Upload
    </a>
@endsection

@section('content')
    <div class="content-card">
        @if($sliderImages->isEmpty())
            <div class="text-center py-5">
                <p class="mb-3">No slider images found.</p>
                <a href="{{ route('admin.slider.create') }}" class="btn btn-primary">
                    Add Your First Slider Image
                </a>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Order</th>
                            <th style="width: 150px;">Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sortable-slides">
                        @foreach($sliderImages as $slide)
                            <tr data-id="{{ $slide->id }}">
                                <td>
                                    <span class="handle" style="cursor: move;">{{ $slide->sort_order }}</span>
                                    <input type="hidden" name="order" value="{{ $slide->sort_order }}">
                                </td>
                                <td>
                                    @if($slide->image_path)
                                        <img src="{{ asset('storage/' . $slide->image_path) }}" alt="{{ $slide->title }}" style="width: 120px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <div style="width: 120px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #aaa;">No Image</div>
                                    @endif
                                </td>
                                <td>{{ $slide->title }}</td>
                                <td>{{ Str::limit($slide->description, 50) }}</td>
                                <td>
                                    @if($slide->is_active)
                                        <span style="color: #28a745;">Active</span>
                                    @else
                                        <span style="color: #dc3545;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.slider.edit', $slide) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem;">Edit</a>
                                        <form action="{{ route('admin.slider.destroy', $slide) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slider image?');">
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
        $("#sortable-slides").sortable({
            handle: ".handle",
            update: function(event, ui) {
                const slides = [];
                $("#sortable-slides tr").each(function(index) {
                    const id = $(this).data('id');
                    $(this).find('span.handle').text(index + 1);
                    $(this).find('input[name="order"]').val(index + 1);
                    slides.push({
                        id: id,
                        order: index + 1
                    });
                });
                
                // Send AJAX request to update order
                $.ajax({
                    url: '{{ route("admin.slider.update-order") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        slides: slides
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