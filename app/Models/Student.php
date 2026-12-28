<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'image_path',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn (mixed $value, array $attributes): ?string => isset($attributes['image_path'])
                ? asset('storage/'.$attributes['image_path'])
                : null,
        );
    }
}
