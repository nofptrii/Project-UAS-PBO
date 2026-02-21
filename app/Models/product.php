<?php

namespace App\Models;

use illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

Class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'slug',       
        'image',
        'price',
        'category_id'
    ];

    public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
}