<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $guarded = [];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function secondHandProduct(): BelongsTo
    {
        return $this->belongsTo(SecondHandProduct::class, 'second_hand_product_id');
    }

    public function clearanceProduct(): BelongsTo
    {
        return $this->belongsTo(ClearanceProduct::class, 'clearance_product_id');
    }
}
