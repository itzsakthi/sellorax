<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClearanceProduct extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'stock' => 'integer',
        'images' => 'array',
    ];

    public function getGalleryImagesAttribute(): array
    {
        $list = is_array($this->images) ? array_values(array_filter($this->images)) : [];
        if (empty($list) && !empty($this->image)) {
            $list = [$this->image];
        }
        return array_slice($list, 0, 5);
    }
}
