<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAppliance extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function issues()
    {
        return $this->hasMany(ServiceIssue::class, 'service_appliance_id');
    }
}
