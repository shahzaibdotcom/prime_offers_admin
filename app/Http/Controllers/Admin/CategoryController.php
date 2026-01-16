<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Traits\UploadsImages;

class CategoryController extends Controller
{
    use UploadsImages;
    public function index()
    {
        $categories = Category::paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories,name',
            'icon' => 'nullable',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('icon_file')) {
            $data['icon'] = $this->uploadImage($request->file('icon_file'), 'categories');
        }

        $data['slug'] = \Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully');
    }
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id,
            'icon' => 'nullable',
            'is_active' => 'boolean'
        ]);

        if ($request->hasFile('icon_file')) {
            $this->deleteOldImage($category->icon);
            $data['icon'] = $this->uploadImage($request->file('icon_file'), 'categories');
        }

        $data['slug'] = \Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
