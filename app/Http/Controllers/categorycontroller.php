<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\admincategory;

class categorycontroller extends Controller
{
    public function index()
    {
        $catarray = admincategory::all();
        return view('admin.index-categories', compact('catarray'));
    }

    public function create()
    {
        return view('admin.create-categories');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        admincategory::create([
            'category_name' => $request->name
        ]);

        return redirect('admin/categories')
            ->with('success', 'Category has been added');
    }

    public function edit(string $id)
    {
        $catarray = admincategory::findOrFail($id);
        return view('admin.edit-categories', compact('catarray'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category = admincategory::findOrFail($id);

        $category->category_name = $request->name;
        $category->save();

        return redirect('admin/categories')
            ->with('success', 'Category updated successfully');
    }

    public function destroy(string $id)
    {
        $category = admincategory::findOrFail($id);
        $category->delete();

        return redirect('admin/categories')
            ->with('success', 'Category deleted successfully');
    }

    
}