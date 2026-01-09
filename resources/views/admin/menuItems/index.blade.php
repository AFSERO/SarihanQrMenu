
{{-- filepath: /Applications/MAMP/htdocs/qrMenu/laravel/resources/views/admin/menuItems/index.blade.php --}}
@extends('admin.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Menu Items</h1>
    <a href="{{ route('menu-items.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add Menu Item</a>
    <table class="w-full mt-4 bg-white rounded shadow">
        <tr class="bg-gray-200">
            <th class="p-2">Image</th>
            <th class="p-2">Name</th>
            <th class="p-2">Category</th>
            <th class="p-2">Price</th>
            <th class="p-2">Actions</th>
        </tr>
        @foreach($category->items as $item)
            <tr>
                <td class="p-2">
                    @if($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" class="h-12">
                    @endif
                </td>
                <td class="p-2">{{ $item->name }}</td>
                <td class="p-2">{{ $item->category->name ?? '-' }}</td>
                <td class="p-2">{{ $item->price }}</td>
                <td class="p-2">
                    <a href="{{ route('menu-items.edit', $item) }}" class="text-blue-500">Edit</a> |
                    <form action="{{ route('menuItems.destroy', $item) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-500">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection