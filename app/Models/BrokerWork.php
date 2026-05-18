<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrokerWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid',
        'broker_id',
        'start_date',
        'end_date',
        'notes',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the broker that owns the work.
     */
    public function broker(): BelongsTo
    {
        return $this->belongsTo(Broker::class);
    }

    /**
     * Get the work metas.
     */
    public function metas(): HasMany
    {
        return $this->hasMany(BrokerWorkMeta::class, 'broker_work_id');
    }

    /**
     * Get a specific meta value.
     */
    public function getMeta(string $key, $default = null)
    {
        $meta = $this->metas()->where('meta_key', $key)->first();
        return $meta ? $meta->meta_value : $default;
    }
}