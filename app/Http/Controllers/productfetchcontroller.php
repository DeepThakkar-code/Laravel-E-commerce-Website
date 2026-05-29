<?php

namespace App\Http\Controllers;
use App\Models\admincategory;
use App\Models\adminproduct;

class productfetchcontroller extends Controller
{

    public function fetchproduct()
    {
        $fetchp = adminproduct::all();
        return view('user.products', compact('fetchp'));
    }

    public function fetchcategory(){
        $fetchp = admincategory::all();
        return view('user.sidebar',compact('fetchp'));
    }

    public function fetchproductdetails($id)
    {
        // current product
        $product = adminproduct::findOrFail($id);

        // simple related products (exclude current product)
        $relatedProducts = adminproduct::where('product_id', '!=', $id)
            ->take(8)
            ->get();

        return view('user.product-details', compact('product', 'relatedProducts'));
    }

}

