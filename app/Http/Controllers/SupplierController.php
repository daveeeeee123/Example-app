<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = \App\Models\Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_email'  => 'required|email|max:255',
            'contact_number' => 'nullable|string|max:20',
        ]);

        \App\Models\Supplier::create($validated);

        return redirect()->back()->with('success', 'Supplier added successfully!');
    }

    public function update(Request $request, \App\Models\Supplier $supplier)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_email'  => 'required|email|max:255',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $supplier->update($validated);

        return redirect()->back()->with('success', 'Supplier updated successfully!');
    }
}
