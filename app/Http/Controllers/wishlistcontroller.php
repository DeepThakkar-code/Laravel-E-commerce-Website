<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\adminproduct;
use App\Models\wishlist;

class wishlistcontroller extends Controller
{
    public function showwishlist()
    {

        $wishlistproduct = wishlist::join('adminproducts', 'wishlists.product_id', '=', 'adminproducts.product_id')->select('wishlists.*', 'adminproducts.product_name', 'adminproducts.product_image','adminproducts.product_price')->get();
        return view('user.wishlist', compact('wishlistproduct'));
    }
    // 
    public function addToWishlist(request $request, $id)
    {
        $pdata = adminproduct::find($id);

        if (!$pdata) {
            return "product not found";
        }
        wishlist::create([
            'user_id' => 1,// static for now
            'product_id' => $id,
        ]);
        return redirect('/wishlist')->with('sucess', 'product added to wishlist');
    }

    public function deletewishlist($id)
    {
        wishlist::where('wishlist_id', $id)->delete();
        return redirect('/wishlist')->with('sucess', 'product deleteded to wishlist');
    }
}
