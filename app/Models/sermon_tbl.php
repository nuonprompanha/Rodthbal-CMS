<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sermon_tbl extends Model
{
    protected $table = 'sermon_tbls';

    protected $fillable = [
        'title',
        'description',
        'speaker',
        'sermon_date',
        'youtube_url',
        'image_cover',
    ];

    protected $casts = [
        'sermon_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
