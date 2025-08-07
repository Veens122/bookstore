<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //define the controller class method in the categoryController Return category by latest and paginate by 10

        // $categories = Category::latest()->paginate(10); //use this if you are using laravel pagination
        // return view('admin.category.category-list', [
        //     'categories' => category::latest()->get();
        // ]);
        $categories = Category::latest()->get();
        return view('admin.category.category-list', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate using Request method, in categories table
        // $validator = validator()::make($request->all(), [
        //     'name' => 'required|string',
        //     'email' => 'required|email|unique:categories,email|max:255',
        //     'password' => 'required|min:5|max:40',
        //     'confirm_password' => 'required|min:5|max:40|same:password',
        // ], [
        //     "email.unique" => "This email is already registered. Please use a different email.",
        // ]);        

        $request->validate([
            'name' => 'required|string|unique:categories|max:255',
        ], [
            'name.unique' => 'Category already exist.',
        ]);

        Category::create(['name' => $request->name]);

        return redirect()->back()->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        //
        $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id . '|max:255'
        ]);

        $category->update(['name' => $request->name]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        //this uses model binding
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully');
    }

    // This manually find the id and delete
    // public function destroy($id)
    // {
    //     //
    //     $category = Category::findOrFail($id);
    //     $category->delete();
    //     return redirect()->route('categories.index')->with('success', 'Category deleted successfully');

    // }
}
