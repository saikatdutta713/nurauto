<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceBooking extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'bike_id',
        'service_date',
        'time_slot',
        'services',
        'total_cost',
        'invoice_url',
    ];

    // Casts to proper types
    protected $casts = [
        'services' => 'array',        // Automatically converts JSON to array
        'service_date' => 'date:Y-m-d', // Returns date in Y-m-d format
    ];

    /**
     * Relationship: Each booking belongs to a bike
     */
    public function bike()
    {
        return $this->belongsTo(Bike::class);
    }

    /**
     * Optional: Accessor to get formatted services names
     */
    public function getServiceNamesAttribute()
    {
        $allServices = [
            1 => 'Basic Checkup (Free)', 2 => 'Oil Change (Free)', 3 => 'Battery Check (Free)',
            4 => 'Brake Service (₹300)', 5 => 'Engine Tuneup (₹350)', 6 => 'Wheel Alignment (₹499)',
            7 => 'Full Service (₹699)', 8 => 'Chain Lubrication (₹249)', 9 => 'Air Filter Change (₹349)',
            10 => 'Headlight Fix (₹50)', 11 => 'Tail Light Fix (₹150)', 12 => 'Spark Plug Change (₹200)',
            13 => 'Coolant Topup (₹399)', 14 => 'Clutch Adjustment (₹249)', 15 => 'Gear Adjustment (₹349)',
            16 => 'Other Minor Fix (₹100)',
        ];

        return collect($this->services)->map(fn($srv) => $allServices[$srv] ?? null)->filter()->all();
    }
}
