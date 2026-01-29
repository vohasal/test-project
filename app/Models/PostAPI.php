<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostAPI extends Model
{
    protected $fillable = ['title', 'content', 'category_id'];

    protected $hidden = ['created_at'];

    public function  category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
