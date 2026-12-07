<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{   
    use SoftDeletes;
    protected $fillable = ['title', 'body', 'published'];
    public function scopePublished($query){
      return $query->where('published', true);       
    }
}
