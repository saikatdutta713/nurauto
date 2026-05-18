<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrokerWorkMeta extends Model
{
    use HasFactory;

    protected $fillable = [
        'broker_work_id',
        'meta_key',
        'meta_value',
        'status',
        'created_by',
        'updated_by'
    ];

    /**
     * Get the broker work that owns the meta.
     */
    public function brokerWork(): BelongsTo
    {
        return $this->belongsTo(BrokerWork::class);
    }
}