<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrokerCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid',
        'broker_id',
        'customer_id', // New
        'amount',
        'description',
        'date',
        'status',
        'payment_mode', // New
        'receipt_file', // New
        'created_by',
        'updated_by',
        'approved_by',
        'rejected_by',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
