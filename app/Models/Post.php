<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'title_en',
        'slug_en',
        'content_en',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
