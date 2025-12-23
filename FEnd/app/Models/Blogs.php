<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Blogs extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'title',
        'des',
        'detail',
        'category',
        'public',
        'data_public',
        'position',
        'thumbs',
    ];

    protected static function booted(): void
    {
        static::creating(function (Model $model) {
            $model->id = (string) Str::uuid();
        });
    }
}
