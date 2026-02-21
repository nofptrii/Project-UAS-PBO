<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = ['is_open', 'closed_message', 'closed_from', 'closed_until'];

    protected $casts = [
        'is_open' => 'boolean',
        'closed_from' => 'datetime',
        'closed_until' => 'datetime',
    ];
}