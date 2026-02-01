<?php

namespace App\Http\Controllers;

use App\Models\comments;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //
    public function index(){
        $comments = Comments::all(); // Fetch all comments
        return view('comments', ['comments' => $comments]);
    }
    public function comments(Request $request){
        $comment=new comments;
        $comment->feedback=request('feedback');
        $comment->save();
        return redirect()->back()->with('success', 'Your feedback have been submitted successfully');
    }
}
