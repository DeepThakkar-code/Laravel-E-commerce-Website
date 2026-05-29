<?php

namespace App\Http\Controllers;
use App\Models\adminproduct;
use Illuminate\Http\Request;
use App\Models\cart;

class usercart extends Controller
{
    // Show products
    public function showproduct()
    {
        $cartproduct = cart::join('adminproducts', 'carts.product_id', '=', 'adminproducts.product_id')
        ->select('carts.*', 'adminproducts.product_name','adminproducts.product_image')
        ->get();            
        
        return view('user.view-cart', compact('cartproduct'));
    }

    //2️⃣ POST → Process Add to Cart
    public function addToCart(Request $request, $id)
    {
        $pdata = adminproduct::find($id);
       
        if (!$pdata) {
            return "Product not found";
        }
        cart::create([
            'user_id' => 1, // static for now
            'product_id' => $id,
            'qty' => 1,
            'price' => $pdata->product_price
        ]);
        return redirect('/cart')->with('success', 'Product added to cart');
    }

    public function deletecart($id)
    {
        cart::where('cart_id', $id)->delete();
        return redirect('/cart')->with('success', 'Product deleted to cart');

    }



}