<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    protected $fillable = [
        'badge',
        'date',
        'title',
        'image',
        'description',
        'detail',
    ];
}
