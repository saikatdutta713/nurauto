<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleMeta extends Model
{
    protected $fillable = ['vehicle_id', 'meta_key', 'meta_value'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
