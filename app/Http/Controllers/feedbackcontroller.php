<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // Show Add Feedback Page
    public function create()
    {
        return view('user.add-feedback');
    }

    // Store Feedback
    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'details' => 'required|string'
        ]);

        // ✅ Insert Data
        Feedback::create([
            'feedback_rating' => $request->rating,
            'feedback_details' => $request->details,
            'feedback_date' => now(),
            'user_id' => 1
        ]);

        // ✅ Redirect
        return redirect('display-feedback')
            ->with('success', 'Feedback submitted successfully!');
    }

    // Display Feedback (using all)
    public function display()
    {
        // ✅ Fetch all records
        $feedbacks = Feedback::all();

        return view('user.display-feedback', compact('feedbacks'));
    }
    // flow for explaination 

        // You click Submit
        // redirect() says 👉 “Go to display page”
        // Then display() runs
        // view() says 👉 “Here is your page with data”
        // 🎯 Short memory trick:

        // 👉 Redirect = Change page
        // 👉 View = Show page
}