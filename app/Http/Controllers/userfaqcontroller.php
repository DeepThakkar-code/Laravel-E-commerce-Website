<?php

namespace App\Http\Controllers;
use App\Models\faq;

use Illuminate\Http\Request;

class userfaqcontroller extends Controller
{
    public function index()
    {
        // Only ACTIVE FAQs shown to users
        $faqs = faq::where('faq_status', 1)->get();

        return view('user.faq', compact('faqs'));
    }
}
