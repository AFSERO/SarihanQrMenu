<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('items')->orderBy('position')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'position' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $category = new Category();
        $category->name = $validated['name'];
        $category->description = $request->input('description');
        $category->position = $request->input('position', 0);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/categories'), $filename);
            $category->image_path = 'categories/' . $filename;
        }

        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla oluşturuldu.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'position' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $validated['name'];
        $category->description = $request->input('description');
        $category->position = $request->input('position', 0);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image_path && file_exists(public_path('images/' . $category->image_path))) {
                unlink(public_path('images/' . $category->image_path));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/categories'), $filename);
            $category->image_path = 'categories/' . $filename;
        }

        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->image_path && file_exists(public_path('images/' . $category->image_path))) {
            unlink(public_path('images/' . $category->image_path));
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla silindi.');
    }

    public function reorder(Request $request)
    {
        $positions = $request->input('positions', []);

        foreach ($positions as $position) {
            Category::where('id', $position['id'])->update(['position' => $position['position']]);
        }

        return response()->json(['success' => true]);
    }
}
