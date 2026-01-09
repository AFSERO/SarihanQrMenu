<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;





class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')->orderBy('position')->get();
        return view('admin.menu_items.index', compact('menuItems'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.menu_items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'position' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'available' => 'nullable|boolean',
        ]);

        $menuItem = new MenuItem($request->except('image'));
        $menuItem->position = $request->input('position', 0);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu_items'), $filename);
            $menuItem->image_path = 'menu_items/' . $filename;
        }

        $menuItem->available = $request->has('available');
        $menuItem->save();

        return redirect()->route('admin.menu-items.index')->with('success', 'Menü öğesi başarıyla oluşturuldu.');
    }

    public function edit(MenuItem $menuItem)
    {
        $categories = Category::all();
        return view('admin.menu_items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'position' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'available' => 'nullable|boolean',
        ]);

        $menuItem->fill($request->except('image'));
        $menuItem->position = $request->input('position', 0);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menuItem->image_path && file_exists(public_path('images/' . $menuItem->image_path))) {
                unlink(public_path('images/' . $menuItem->image_path));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu_items'), $filename);
            $menuItem->image_path = 'menu_items/' . $filename;
        }

        $menuItem->available = $request->has('available');
        $menuItem->save();

        return redirect()->route('admin.menu-items.index')->with('success', 'Menü öğesi başarıyla güncellendi.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image_path && file_exists(public_path('images/' . $menuItem->image_path))) {
            unlink(public_path('images/' . $menuItem->image_path));
        }
        $menuItem->delete();
        return redirect()->route('admin.menu-items.index')->with('success', 'Menü öğesi başarıyla silindi.');
    }

    public function reorder(Request $request)
    {
        $positions = $request->input('positions', []);

        foreach ($positions as $position) {
            MenuItem::where('id', $position['id'])->update(['position' => $position['position']]);
        }

        return response()->json(['success' => true]);
    }
}
