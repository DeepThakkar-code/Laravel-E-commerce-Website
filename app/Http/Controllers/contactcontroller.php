<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;
use Illuminate\Support\Facades\Mail;

class contactcontroller extends Controller
{
    public function show()
    {
        return view('user.contact');
    }

    public function showadmin()
    {
        $contacts = contact::all(); // for admin
        return view('admin.contact', compact('contacts'));
    }


    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        // ✅ Store in DB
        $contact = Contact::create([
            'contact_name' => $request->name,
            'contact_email' => $request->email,
            'contact_message' => $request->message
        ]);

        // ✅ Data for email
        $data = [
            'name' => $contact->contact_name,
            'email' => $contact->contact_email,
            'user_message' => $contact->contact_message
        ];

        // ✅ Send Email to USER (confirmation mail)
        Mail::send('user.contact-email', $data, function ($message) use ($contact) {
            $message->to($contact->contact_email) // ✅ user receives email
                ->subject('Thank You for Contacting Us')

                // ✅ FIXED
                ->from('deepthakkar356@gmail.com', 'Website Team');
        });
    
        return back()->with('success', 'Message sent successfully!');
    }
    public function deletedata($id)
    {
        contact::where('contact_id', '=', $id)->delete();
        return redirect('admin/contact')->with('success', 'product has been deleted  Successfully');
    }

    public function view($id)
    {
        $contact = contact::where('contact_id', $id)->first();
        return view('admin.contact-view', compact('contact'));
    }

}