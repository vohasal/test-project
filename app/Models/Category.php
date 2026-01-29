<?php

namespace App\Models;

use App\Integration\Database\Post;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['title'];
    public function post(){
        return $this->hasOne(Post::class, 'category_id', 'id');
    }
}
 
