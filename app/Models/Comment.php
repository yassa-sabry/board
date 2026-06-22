<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Comment extends Model
{
       use HasUuids;
     use HasFactory;
   protected $keyType = 'string';
   public $incrementing = false;
    protected $fillable = [
        'content',
        'author',
        'post_id',
    ];
    protected $guarded = ['id'];
    public function post(){
        return $this ->belongsTo(Post::class);
    }

}
