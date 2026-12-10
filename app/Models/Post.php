<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{   
    use SoftDeletes;
    protected $fillable = ['title', 'body', 'published', 'user_id', 'img_path'];
    public function scopePublished($query){
      return $query->where('published', true);       
    }
    public function user(): BelongsTo{
      return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany{
      return $this->belongsToMany(Category::class);
    }
}
