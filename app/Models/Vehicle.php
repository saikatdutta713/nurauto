<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'qty', 'make', 'model', 'colour', 'chassis_no', 'engine_no', 'in_date', 'exshowroom',
        'dealer_id', 'payment_type', 'key_no', 'service_book_no', 'battery_make', 'battery_no',
        'status', 'sold_date', 'lead_id'
    ];

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function metas()
    {
        return $this->hasMany(VehicleMeta::class);
    }

    public $timestamps = false; // ❌ Disable auto timestamps
}
