<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Rules\ValidCategoryName;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::with('parent')
        ->withCount('products')
        /*leftJoin('categories as parent',
         'categories.parent_id', '=', 'parent.id')
         ->select('categories.*', 'parent.name as parent_name')
           */
           ->filter($request->query())
            ->orderBy('categories.name')
            ->paginate(2);

        if ($categories->isEmpty()) {
                return view('dashboard.categories.index', compact('categories'))->with('info', 'No categories found.');
            }

        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('categories', 'public');
            $validated['image'] = $path;
        }

        Category::create($validated);

        return redirect()->route('dashboard.categories.index')->with('success', 'Category created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::withCount('products')->findOrFail($id);
        $products = $category->products()
            ->with('store')
            ->latest()
            ->paginate(10);

        return view('dashboard.categories.show', compact('category', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::where('id', '!=', $id)
        ->where(function($quere) use ($id) {
          $quere->whereNull('parent_id')
        ->orWhere('parent_id', '!=', $id);
         // Exclude current category from parent selection 
        })->get();
           
        return view('dashboard.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $oldimage= $category->image;
        $validated = $request->validate([
            'name' =>[ 'required','string','max:255', new ValidCategoryName()],
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:active,archived',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('categories', 'public');
            $validated['image'] = $path;
        }
       if ($oldimage && $request->hasFile('image')) {
            // Delete old image if a new one is uploaded
            Storage::disk('public')->delete($oldimage);
        }
        $category->update($validated);

        return redirect()->route('dashboard.categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
       

        return redirect()->route('dashboard.categories.index')->with('success', 'Category deleted successfully!');
    }




    public function trash() {
        $categories=Category::onlyTrashed()->paginate();
        return view('dashboard.categories.trash', compact('categories'));
    }

    public function restore($category_id) {
        $category=Category::onlyTrashed()->findOrFail($category_id);
        $category->restore();
        return redirect()->route('dashboard.categories.trash')->with('success', 'Category restored successfully!');
    }

    public function forceDelete($category_id) {
        $category=Category::onlyTrashed()->findOrFail($category_id);
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->forceDelete();
        return redirect()->route('dashboard.categories.index')->with('success', 'Category permanently deleted successfully!');
    }
}
