<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
    {
        $posts=Post::paginate(10);
        return response($posts ,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Post::create($request->all());
        return response('created succsefully',201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post=Post::find($id);
        if(!$post){
            return response('the post not found',404);
        }
        return response($post,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post=Post::find($id);
        if(!$post){
            return response('the post not found',404);
        }
        $post->update($request->all());
        return response(201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $post=Post::find($id);
       if(!$post){
            return response('the post not found',404);
        }
        $post->delete();
    }
}
