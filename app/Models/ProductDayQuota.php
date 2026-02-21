<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDayQuota extends Model
{
    protected $fillable = ['product_id', 'date', 'quota', 'reserved'];

    protected $casts = [
        'date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}