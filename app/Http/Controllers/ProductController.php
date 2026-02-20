<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::with('category')->get();
        $categories = \App\Models\Category::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'productName'   => 'required|string|max:255',
            'quantity'      => 'required|integer|min:0',
            'categories_id' => 'required|exists:categories,categories_id',
        ]);

        \App\Models\Product::create($validated);

        return redirect()->back()->with('success', 'Product created successfully!');
    }

    public function destroy(\App\Models\Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
