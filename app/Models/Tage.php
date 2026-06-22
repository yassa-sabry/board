<?php

namespace App\Models;
use App\Models\Post;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tage extends Model
{
       use HasUuids;
   protected $keyType = 'string';
   public $incrementing = false;
    protected $fillable = [
        'title'
    ];
    protected $guarded = ['id'];
    public function posts(){
        return $this->belongsToMany(Post::class,'post-tages');
    }
}
