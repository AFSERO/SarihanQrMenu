@extends('layouts.admin')

@section('content')
<h1>Edit Menu Item</h1>

<form action="{{ route('menu-items.update', $menuItem) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Category</label>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ $menuItem->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <label>Name</label>
    <input type="text" name="name" value="{{ $menuItem->name }}" required>

    <label>Description</label>
    <textarea name="description">{{ $menuItem->description }}</textarea>

    <label>Price</label>
    <input type="number" step="0.01" name="price" value="{{ $menuItem->price }}" required>

    <label>Image</label>
    <input type="file" name="image">
    @if($menuItem->image_path)
        <img src="{{ asset('storage/' . $menuItem->image_path) }}" width="100">
    @endif

    <label>
        <input type="checkbox" name="available" {{ $menuItem->available ? 'checked' : '' }}>
        Available
    </label>

    <button type="submit">Update</button>
</form>
@endsection
