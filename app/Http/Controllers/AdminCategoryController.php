<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $categories = Category::withCount('listings')->orderBy('name')->paginate(15);

        return view('admin.categories.index', ['categories' => $categories]);
    }
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('admin.categories.create');
    }
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }
    public function edit(Category $category)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('admin.categories.edit', ['category' => $category]);
    }
    public function update(Request $request, Category $category)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }
    public function destroy(Category $category)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $listingsCount = $category->listings()->count();
        if ($listingsCount > 0) {
            return back()->with('error', "Cannot delete category. It has {$listingsCount} listing(s) assigned.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
