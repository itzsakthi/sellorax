<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceIssue extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
    ];

    public function appliance()
    {
        return $this->belongsTo(ServiceAppliance::class, 'service_appliance_id');
    }
}
