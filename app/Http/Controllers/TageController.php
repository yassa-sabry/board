<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tage;
use Illuminate\Http\Request;

class TageController extends Controller
{
    public function index()
    {
        $tages=Tage::all();
        return view('tage.index',['title' => 'tages' ,'tages'=>$tages]);
    }
    public function create (){
        Tage::create([
            'title'=>'ai'
            
        ]);
      
        return redirect('/tages');
    }
    public function testMemyToMeny(){
        $post=Post::find(2);
        $post->tages()->attach(1);
        $post=Post::find(2);
        $post->tages()->attach(2);
         $post=Post::find(3);
        $post->tages()->attach(1);
        return response()->json(['post1'=>$post->tages]);
    }



}
