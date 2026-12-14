<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSize extends Model
{
    protected $guarded = [];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSizeAttribute()
    {
        return $this->size_name;
    }

    public function getPriceAttribute()
    {
        return $this->selling_price;
    }
}
