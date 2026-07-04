<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $search = request('search');

        $categories = Category::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%$search%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
    ]);

    $data['active'] = $request->input('active') == 1;

    Category::create($data);

    return redirect()->route('admin.categories.index')
        ->with('success', 'Category created successfully');
}
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

  public function update(Request $request, Category $category)
{
    $data = $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
    ]);

    $isActive = $request->input('active') == 1;

    if (!$isActive && $category->workoutMasters()->exists()) {
        return back()
            ->withInput()
            ->with('error', 'This category is used in workouts. You cannot inactivate it.');
    }

    $data['active'] = $isActive;

    $category->update($data);

    return redirect()->route('admin.categories.index')
        ->with('success', 'Category updated successfully');
}

    public function destroy(Category $category)
    {
        if ($category->workoutMasters()->exists()) {
            return back()->with('error', 'This category is used in workouts. You cannot delete it.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully');
    }
}
