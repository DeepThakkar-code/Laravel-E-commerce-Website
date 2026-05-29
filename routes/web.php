<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\buynowcontroller;
use App\Http\Controllers\faqcontrolller;
use App\Http\Controllers\placeordercontroller;
use App\Http\Controllers\usercart;
use App\Http\Controllers\userfaqcontroller;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\adminauthcontroller;
use App\Http\Controllers\contactcontroller;
use App\Http\Controllers\productfetchcontroller;
use App\Http\Controllers\wishlistcontroller;
use App\Http\Controllers\feedbackcontroller;

// ================= ADMIN =================

// middleware



Route::get('admin/adminpanel', [placeordercontroller::class, 'adminshoworder'])->middleware('admin');


Route::get('/admin/user', function () {
    return view('admin.user');
});

Route::resource('admin/products', ProductsController::class);
Route::resource('admin/categories', CategoryController::class);
Route::resource('admin/faqs', faqcontrolller::class);

Route::get('admin/contact', [contactcontroller::class, 'showadmin']);
Route::post('admin/contact/delete/{id}', [contactcontroller::class, 'deletedata']);
Route::get('admin/contact/view/{id}', [contactcontroller::class, 'view']);



// ================= USER =================

// Homepage
Route::get('/', function () {
    return view('user.index');// changed from welcome
})->middleware(['auth', 'user']);

Route::get('/about', function () {
    return view('user.about');
});



// Contact
Route::get('contact', [contactcontroller::class, 'show']);
Route::post('contactprocess', [contactcontroller::class, 'store']);


// myprofile 
Route::get('/myprofile', function () {
    return view('user.myprofile');
});

// Products
Route::get('/products', [productfetchcontroller::class, 'fetchproduct']);
Route::get('/show/product/{id}', [productfetchcontroller::class, 'fetchproductdetails']);

// category 
Route::get('/categories', [productfetchcontroller::class, 'fetchcategory']);
// Cart
Route::get('/cart', [usercart::class, 'showProduct']);
Route::post('/add-to-cart-process/{id}', [usercart::class, 'addToCart']);
Route::get('/cart/delete/{id}', [usercart::class, 'deletecart']);

// Buy now
Route::post('/buynowprocess/{id}', [buynowcontroller::class, 'buyNow']);
Route::post('/buynow-place', [buynowcontroller::class, 'buyNowPlace']);

// Wishlist
Route::get('/wishlist', [wishlistcontroller::class, 'showwishlist']);
Route::post('/add-to-wishlist-process/{id}', [wishlistcontroller::class, 'addToWishlist']);
Route::get('/wishlist/delete/{id}', [wishlistcontroller::class, 'deletewishlist']);

// Orders
Route::get('/placeorder', [placeordercontroller::class, 'showplaceorder']);
Route::post('/placeorderprocess', [placeordercontroller::class, 'placeorderprocess']);
Route::get('/online-payment/{id}', [placeordercontroller::class, 'onlinePayment']);
Route::post('/payment-success', [placeordercontroller::class, 'Paymentprocess']);

Route::get('/myorders', [placeordercontroller::class, 'myorder']);
Route::get('/order-details/{order_id}', [placeordercontroller::class, 'orderDetails']);

// Feedback
Route::get('/add-feedback', [feedbackcontroller::class, 'create']);
Route::post('/add-feedback-process', [feedbackcontroller::class, 'store']);
Route::get('/display-feedback', [feedbackcontroller::class, 'display']);

// FAQ
Route::get('/faqs', [userfaqcontroller::class, 'index']);


// ================= AUTH (IMPORTANT) =================

// Dashboard (protected)
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Profile (protected)
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// KEEP THIS LAST
require __DIR__ . '/auth.php';