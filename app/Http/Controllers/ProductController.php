<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(15);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'    => 'required|string|max:200',
            'product_type'    => 'required|in:standard,custom',
            'bottle_shape'    => 'required|in:round,square,premium',
            'bottle_capacity' => 'required|in:250ml,500ml,1L,2L',
            'unit_price'      => 'required|numeric|min:0',
            'status'          => 'required|in:active,inactive',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name'    => 'required|string|max:200',
            'product_type'    => 'required|in:standard,custom',
            'bottle_shape'    => 'required|in:round,square,premium',
            'bottle_capacity' => 'required|in:250ml,500ml,1L,2L',
            'unit_price'      => 'required|numeric|min:0',
            'status'          => 'required|in:active,inactive',
        ]);

        $product->update($request->except(['_token', '_method']));
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['status' => $product->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success', 'Product status updated.');
    }
}
