<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'content',
        'avatar_path',
        'is_visible',
    ];
    protected $casts = [
        'is_visible' => 'boolean',
    ];
}
