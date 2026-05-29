<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\adminproduct;
use App\Models\admincategory; // ✅ ADD THIS

class productscontroller extends Controller
{
    public function index()
    {
        $productarray = adminproduct::all();
        $categories = admincategory::all();
        return view('admin.index-product', compact('productarray', 'categories'));
    }

    public function create()
    {
        $categories = admincategory::all(); // ✅ fetch categories
        return view('admin.create-product', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category_id' => 'required', // ✅ ADD
            'image' => 'required|mimes:jpg,png,jpeg|max:3072'
        ]);

        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path('uploads/products'), $imageName);

        adminproduct::create([
            'product_name' => $request->name,
            'product_price' => $request->price,
            'product_description' => $request->description,
            'category_id' => $request->category_id, // ✅ ADD
            'product_image' => $imageName
        ]);

        return redirect('/admin/adminpanel')
            ->with('success', 'Product has been added');
    }

    public function edit(string $id)
    {
        $productarray = adminproduct::findOrFail($id);
        $categories = admincategory::all(); // ✅ ADD

        return view('admin.edit-product', compact('productarray', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category_id' => 'required', // ✅ ADD
            'image' => 'nullable|image'
        ]);

        $product = adminproduct::findOrFail($id);

        $product->product_name = $request->name;
        $product->product_price = $request->price;
        $product->product_description = $request->description;
        $product->category_id = $request->category_id; // ✅ ADD

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $imageName);

            $product->product_image = $imageName;
        }

        $product->save();

        return redirect('/admin/adminpanel')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(string $id)
    {
        $product = adminproduct::findOrFail($id);
        $product->delete();

        return redirect('/admin/adminpanel')
            ->with('success', 'Product deleted successfully');
    }
}