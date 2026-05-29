<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts=Post::all();
        return view('post.index',['title' => 'dashboard' ,'posts'=>$posts]);
    }
    public function create (){
      Post::factory()->count(100)->create();
      
        return redirect('/posts');
    }
    public function show($id){
        $data=Post::find($id);
       // dd($data);
        return view ('post.show ',['post'=>$data,'title'=>'PostDataels']);
        
    }
    public function delete($id){
        Post::destroy($id);
        return redirect('/comments');
    }


}
