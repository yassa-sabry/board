<?php

namespace App\Http\Controllers;

use App\Models\Comment;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    
    public function index (){
       $comments= Comment::all();
        return view('comment.index',['comments'=>$comments,'title' => 'show comments']);
    }
    public function create (){
         Comment::factory()->count(100)->create();
        return redirect('/comments');
    }
}
