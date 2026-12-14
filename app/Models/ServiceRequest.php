<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $guarded = [];

    public function getIdAttribute()
    {
        return $this->booking_number ?? ('SRV-' . ($this->attributes['id'] ?? '1001'));
    }
}
