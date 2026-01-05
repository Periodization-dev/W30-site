<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadLink extends Model
{
    protected $fillable = [
        'platform_name',
        'lead_in_text',
        'url',
        'button_bg_color',
        'button_hover_bg_color',
        'button_text_color',
        'button_hover_text_color',
        'icon_path',
        'version',
        'size',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
