<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categories_name' => 'required|string|max:255|unique:categories,categories_name',
        ]);

        \App\Models\Category::create($validated);

        return redirect()->back()->with('success', 'Category created successfully!');
    }
}
