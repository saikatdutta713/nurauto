<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bike_name',
        'bike_number',   // ✅ NEW FIELD
        'bike_category',
        'bike_model',
        'bike_cc',
    ];
}
