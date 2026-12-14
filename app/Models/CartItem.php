<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $guarded = [];

    public function secondHandProduct(): BelongsTo
    {
        return $this->belongsTo(SecondHandProduct::class, 'second_hand_product_id');
    }

    public function clearanceProduct(): BelongsTo
    {
        return $this->belongsTo(ClearanceProduct::class, 'clearance_product_id');
    }

    public function getProductAttribute()
    {
        if ($this->product_type === 'clearance') {
            return $this->clearanceProduct;
        }
        return $this->secondHandProduct;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
