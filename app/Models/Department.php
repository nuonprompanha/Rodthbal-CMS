<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Department extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    protected static function booted(): void
    {
        static::creating(function (Department $department) {
            if (empty($department->slug) && !empty($department->name)) {
                $department->slug = Str::slug($department->name);
            }
        });
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
