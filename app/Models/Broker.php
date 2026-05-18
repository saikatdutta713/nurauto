<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Broker extends Model
{
    use HasFactory;

    protected $table = 'brokers';

    protected $fillable = [
        'uid',
        'name',
        'phone',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'uid' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /**
     * Relationship: Broker has many metas.
     */
    public function metas()
    {
        return $this->hasMany(BrokerMeta::class, 'ref_parent');
    }

    /**
     * Get a meta value by key.
     */
    public function getMeta(string $key, $default = null)
    {
        $meta = $this->metas()->where('meta_key', $key)->first();
        return $meta ? $meta->meta_value : $default;
    }

    /**
     * Set (create or update) a meta value by key.
     */
    public function setMeta(string $key, $value, $status = 'active')
    {
        return $this->metas()->updateOrCreate(
            ['meta_key' => $key, 'ref_parent' => $this->id],
            ['meta_value' => $value, 'status' => $status, 'created_by' => auth()->id(), 'updated_by' => auth()->id()]
        );
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editRequest()
    {
        return $this->metas()->where('meta_key', 'edit_request')->latest();
    }

    public function hasEditRequestPending()
    {
        return $this->editRequest()->where('meta_value', 'pending')->exists();
    }

    public function isEditApprovedForUser($userId)
    {
        return $this->editRequest()
            ->where('created_by', $userId)
            ->where('meta_value', 'approved')
            ->exists();
    }

    public function getEditRequestUser()
    {
        $request = $this->metas()
            ->where('meta_key', 'edit_request')
            ->where('meta_value', 'pending')
            ->latest()
            ->first();

        return $request ? User::find($request->created_by) : null;
    }

    /**
     * Get the broker works.
     */
    public function works(): HasMany
    {
        return $this->hasMany(BrokerWork::class);
    }

    /**
     * Get the broker commissions.
     */
    public function commissions()
    {
        return $this->hasMany(BrokerCommission::class);
    }

    /**
     * Get the latest work.
     */
    public function latestWork()
    {
        return $this->hasOne(BrokerWork::class)->latestOfMany('created_at');
    }
}