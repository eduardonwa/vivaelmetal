<?php

namespace App\Models;

use Database\Factories\GuestbookEntryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestbookEntry extends Model
{
    /** @use HasFactory<GuestbookEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'message',
        'website',
        'is_private',
    ];

    protected $attributes = [
        'is_approved' => false,
        'is_private' => false,
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'is_private' => 'boolean',
        ];
    }
}
