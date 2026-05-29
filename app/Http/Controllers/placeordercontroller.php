<?php

namespace App\Http\Controllers;

use App\Models\orderdetails;
use Illuminate\Http\Request;
use App\Models\adminproduct;
use App\Models\ordermaster;
use App\Models\shippingdetails;
use App\Models\cart;
use Illuminate\Support\Facades\Mail;

class placeordercontroller extends Controller
{
    public function showplaceorder()
    {
        $fetchp = adminproduct::all();
        return view('user.placeorder', compact('fetchp'));
    }

    public function placeorderprocess(Request $request)
    {
        $user_id = 1;

        // 1️⃣ Cart fetch
        $cartitem = cart::where('user_id', $user_id)->get();

        if ($cartitem->isEmpty()) {
            return back()->with('error', 'Cart is empty');
        }

        $total = 0;

        foreach ($cartitem as $item) {
            $total += $item->price * $item->qty;
        }

        // 2️⃣ Create Order
        $order = ordermaster::create([
            'user_id' => $user_id,
            'order_status' => 'pending',
            'order_date' => now(),
            'payment_method' => $request->payment_method,
            'payment_status' => ($request->payment_method == 'online') ? 'pending' : 'cod',
            'total_amount' => $total
        ]);

        // 3️⃣ Order Details
        foreach ($cartitem as $item) {
            orderdetails::create([
                'order_id' => $order->order_id,
                'product_id' => $item->product_id,
                'product_qty' => $item->qty,
                'product_price' => $item->price,
            ]);
        }

        // 4️⃣ Shipping
        shippingdetails::create([
            'order_id' => $order->order_id,
            'shipping_name' => $request->name,
            'shipping_phone' => $request->phone,
            'shipping_email' => $request->email,
            'shipping_address' => $request->address,
            'shipping_city' => $request->city,
            'shipping_pincode' => $request->pincode
        ]);

        // 5️⃣ Clear cart
        cart::where('user_id', $user_id)->delete();

        // 6️⃣ 📩 EMAIL SEND (ONLY ONCE)
        $data = [
            'order_id' => $order->order_id,
            'total' => $total,
            'name' => $request->name,
            'email' => $request->email,

            // IMPORTANT: convert cart data to array for blade
            'items' =>  $cartitem->map(function ($item) {
                return [
                    'name' => $item->product_name, // column name
                    'qty' => $item->quantity,
                    'price' => $item->price,
                ];
            })->toArray(),

        ];


        Mail::send('user.order-confirmation-email', $data, function ($message) use ($order, $request) {

            $message->to($request->email)
                ->subject('Order Placed Successfully');

            $message->from('deepthakkar356@gmail.com', 'My Store');

            $message->replyTo($request->email, $request->name);
        });

        // 7️⃣ Redirect
        if ($request->payment_method == 'online') {
            return redirect('/online-payment/' . $order->order_id);
        } else {
            return redirect('/myorders')->with('success', 'Order placed with COD');
        }
    }


    public function myorder()
    {
        // after placing order logic
        $userOrders = ordermaster::where('user_id', 1)->get();
        return view('user.myorders', compact('userOrders'));
    }
    // order detail logic
    public function orderDetails($order_id)
    {
        // ORDER
        $order = ordermaster::where('order_id', $order_id)->first();
        // dd($order);

        // PRODUCTS
        $products = orderdetails::join('adminproducts', 'orderdetails.product_id', '=', 'adminproducts.product_id')
            ->where('orderdetails.order_id', $order_id)
            ->select(
                'orderdetails.product_qty',
                'adminproducts.product_name',
                'adminproducts.product_price',
                'adminproducts.product_image'
            )
            ->get();
        // dd(orderdetails::all());

        $shipping = shippingdetails::where('order_id', $order_id)->first();

        // // STEPPER
        $steps = ['pending', 'confirmed', 'packed', 'shipped', 'delivered'];

        $status = $order->order_status ?? 'pending';

        $currentIndex = array_search($status, $steps);
        $currentIndex = ($currentIndex !== false) ? $currentIndex : 0;

        return view('user.view-order', compact(
            'order',
            'products',
            'shipping',
            'steps',
            'currentIndex'
        ));


    }
    // show apyment view 
    public function onlinePayment($id)
    {
        $order = ordermaster::where('order_id', $id)->first();

        return view('user.payment-online', compact('order'));
    }

    public function paymentProcess(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:ordermasters,order_id'
        ]);

        $order = ordermaster::where('order_id', $request->order_id)->first();

        // already paid check
        if ($order->payment_status == 'paid') {
            return redirect('/myorders')->with('info', 'Already Paid');
        }

        // ONLINE PAYMENT
        if ($order->payment_method == 'online') {

            $order->update([
                'payment_status' => 'paid',     // ✅ FIX
                'order_status' => 'confirmed'  // ✅ FIX
            ]);

            return redirect('/myorders')->with('success', 'Payment Successful!');
        }

        // COD (no change needed)
        return redirect('/myorders');
    }
    // for adminpabel orded_Details
    public function adminshoworder()
    {

        $products = orderdetails::all();
        return view('admin.adminpanel', compact('products'));
    }

}