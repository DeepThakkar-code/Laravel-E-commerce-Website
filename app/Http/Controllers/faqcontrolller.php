<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\faq;

class faqcontrolller extends Controller
{
    public function index()
    {
        $faqs = faq::all();
        return view('admin.index-faq', compact('faqs'));
    }

    public function create()
    {
        return view('admin.create-faq');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required'
        ]);

        faq::create([
            'faq_question' => $request->question,
            'faq_answer' => $request->answer,
            'faq_status' => $request->status
        ]);

        return redirect()->back()->with('success', 'FAQ added successfully!');
    }

    public function edit(string $id)
    {
        $faq = faq::findOrFail($id);
        return view('admin.edit-faq', compact('faq'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required'
        ]);

        $faq = faq::findOrFail($id);

        $faq->faq_question = $request->question;
        $faq->faq_answer   = $request->answer;
        $faq->faq_status   = $request->status;

        $faq->save(); // ✅ IMPORTANT

        return redirect('admin/faqs')->with('success', 'FAQ updated successfully!');
    }

    public function destroy(string $id)
    {
        faq::where('faq_id', $id)->delete();
        return redirect('admin/faqs');
    }
}