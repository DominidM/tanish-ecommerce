<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    protected $fillable = [
        'type',
        'reference',
        'name',
        'email',
        'phone',
        'payload',
        'ip',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
