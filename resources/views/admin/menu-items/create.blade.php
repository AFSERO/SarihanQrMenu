@extends('admin.layout')

@section('content')
<h1>Create Menu Item</h1>

<form action="{{ route('menu-items.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Category</label>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Price</label>
    <input type="number" step="0.01" name="price" required>

    <label>Image</label>
    <input type="file" name="image">

    <label>
        <input type="checkbox" name="available" checked>
        Available
    </label>

    <button type="submit">Save</button>
</form>
@endsection
