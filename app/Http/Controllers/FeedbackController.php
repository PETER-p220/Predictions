<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use App\Events\FeedbackSubmitted;

class FeedbackController extends Controller
{
    //

    public function showForm()
    {
        return view('feedback.form');
    }

    public function submitFeedback(Request $request)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $feedback = Feedback::create($validated);

        // Trigger the Pusher event
        event(new FeedbackSubmitted($feedback));

        return redirect()->route('feedback.form')->with('success', 'Feedback submitted!');
    }
}
