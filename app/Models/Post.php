<?php

namespace App\Models;

use App\Models\Comment ;
use App\Models\Tage ;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasUuids;
     use HasFactory;
   protected $keyType = 'string';
   public $incrementing = false;
    protected $fillable = [
        'title',
        'content',
        'published',
        'author'
    ];
    protected $guarded = [
        'id'
    ];
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    public function tages(){
        return $this->belongsToMany(Tage::class,'post-tages');
    }
}
