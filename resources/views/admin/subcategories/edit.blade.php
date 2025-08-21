@extends('admin.layouts.app')

@section('title', 'Edit Subcategory')

@section('page-title', 'Edit Subcategory')

@section('content')
    <div class="content-card">
        <form action="{{ route('admin.subcategories.update', $subcategory) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $subcategory->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $subcategory->name) }}" required>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $subcategory->description) }}</textarea>
                @error('description')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $subcategory->sort_order) }}" min="0">
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Subcategories with lower order values will be displayed first.</div>
                @error('sort_order')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <div style="display: flex; align-items: center;">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $subcategory->is_active) ? 'checked' : '' }} style="margin-right: 10px;">
                    <label for="is_active" style="margin-bottom: 0;">Active</label>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.8rem;">Inactive subcategories will not be displayed on the website.</div>
                @error('is_active')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Update Subcategory</button>
                <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection