<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'date',
        'badge',
        'badge_class',
        'title',
        'description',
        'info',
    ];
}
