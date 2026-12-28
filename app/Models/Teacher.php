<?php

namespace App\Models;

use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'image_path',
        'age',
        'salary',
        'experience',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'salary' => 'decimal:2',
            'experience' => 'integer',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn (mixed $value, array $attributes): ?string => isset($attributes['image_path'])
                ? asset('storage/'.$attributes['image_path'])
                : null,
        );
    }
}
