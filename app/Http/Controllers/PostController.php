<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogPostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $posts=Post::latest()->paginate(3);
        return view('post.index',['title' => 'dashboard' ,'posts'=>$posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create',['title' => 'create new post' ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogPostRequest $request)
    {
        
       $post=new Post();
       $post->title=$request->input('title');
       $post->content=$request->input('content');
       $post->author=$request->input('author');
       $post->published=$request->input('published',false);
       $post->save();
       return redirect('/blog')->with('massege','created succsefully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      $data=Post::find($id);
        return view ('post.show ',['post'=>$data,'title'=>'PostDataels']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post =Post::findorfail($id);
        
        return view('post.edite',['title'=>'edite poste','post'=>$post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogPostRequest $request, string $id)
    {
      $post =Post::findOrFail($id);
      //dd($request->all());
       $post->title=$request->input('title');
       $post->content=$request->input('content');
       $post->author=$request->input('author');
       $post->published=$request->input('published',false);
       $post->save();
       return redirect('/blog')->with('massege','Updated succsefully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Post::destroy($id);
          return redirect('/blog')->with('massege','deleted succsefully');
        
    }
}
