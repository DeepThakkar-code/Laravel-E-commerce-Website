<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\orderdetails;
use App\Models\ordermaster;
use App\Models\adminproduct;
use App\Models\shippingdetails; // ✅ FIXED (missing import)
use Illuminate\Support\Facades\Mail;

class buynowcontroller extends Controller
{
    public function buyNow($id)
    {
        $product = adminproduct::where('product_id', '=', $id)->first();

        return view('user.buynow', compact('product'));

    }
    public function buyNowPlace(Request $request)
    {
        $user_id = 1;

        // ✅ Validation
        $request->validate([
            'product_id' => 'required',
            'payment_method' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        // ✅ Get product
        $product = adminproduct::findOrFail($request->product_id);

        // ✅ Total
        $total = $product->product_price;

        // 1️⃣ Create Order
        $order = ordermaster::create([
            'user_id' => $user_id,
            'order_status' => 'pending',
            'order_date' => now(),
            'payment_method' => $request->payment_method,
            'payment_status' => ($request->payment_method == 'online') ? 'pending' : 'cod',
            'total_amount' => $total
        ]);

        // 2️⃣ Order Details
        orderdetails::create([
            'order_id' => $order->order_id,
            'product_id' => $product->product_id,
            'product_qty' => 1,
            'product_price' => $product->product_price,
        ]);

        // 3️⃣ Shipping
        shippingdetails::create([
            'order_id' => $order->order_id,
            'shipping_name' => $request->name,
            'shipping_phone' => $request->phone,
            'shipping_email' => $request->email,
            'shipping_address' => $request->address,
            'shipping_city' => $request->city,
            'shipping_pincode' => $request->pincode
        ]);

        $data = [
            'order_id' => $order->order_id,
            'total' => $total,
            'name' => $request->name,
            'email' => $request->email,

            // ✅ FIX: Only ONE product in Buy Now
            'items' => [
                [
                    'name' => $product->product_name,
                    'qty' => 1,
                    'price' => $product->product_price,
                ]
            ],

        ];

        // 📩 EMAIL SEND (ONLY ONCE)
        Mail::send('user.order-confirmation-email', $data, function ($message) use ($order, $request) {

            $message->to($request->email)
                ->subject('Order Placed Successfully');

            $message->from('deepthakkar356@gmail.com', 'My Store');

            $message->replyTo($request->email, $request->name);
        });


        // 4️⃣ Redirect
        if ($request->payment_method == 'online') {
            return redirect('/online-payment/' . $order->order_id);
        }

        return redirect('/myorders')->with('success', 'Buy Now Order placed successfully');
    }
}