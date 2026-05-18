<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Lead extends Model
{
    use HasFactory;

    protected $table = 'leads';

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
     * Relationship: Lead has many metas.
     */
    public function metas()
    {
        return $this->hasMany(LeadMeta::class, 'ref_parent');
    }

    /**
     * Get a meta value by key.
     */
    /**
     * Get a meta value by key.
     */
    public function getMeta(string $key, $default = null)
    {
        if ($this->relationLoaded('metas')) {
            $meta = $this->metas->firstWhere('meta_key', $key);
            return $meta ? $meta->meta_value : $default;
        }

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
        if ($this->relationLoaded('metas')) {
            return $this->metas->where('meta_key', 'edit_request')
                        ->where('meta_value', 'pending')
                        ->isNotEmpty();
        }
        return $this->editRequest()->where('meta_value', 'pending')->exists();
    }

    public function isEditApprovedForUser($userId)
    {
        if ($this->relationLoaded('metas')) {
            return $this->metas->where('meta_key', 'edit_request')
                        ->where('created_by', $userId)
                        ->where('meta_value', 'approved')
                        ->isNotEmpty();
        }

        return $this->editRequest()
            ->where('created_by', $userId)
            ->where('meta_value', 'approved')
            ->exists();
    }

    public function getEditRequestUser()
    {
        if ($this->relationLoaded('metas')) {
            $request = $this->metas->where('meta_key', 'edit_request')
                        ->where('meta_value', 'pending')
                        ->sortByDesc('created_at') // simulate latest()
                        ->first();
            
            return $request ? User::find($request->created_by) : null;
        }

        $request = $this->metas()
            ->where('meta_key', 'edit_request')
            ->where('meta_value', 'pending')
            ->latest()
            ->first();

        return $request ? User::find($request->created_by) : null;
    }

    public function followups()
    {
        return $this->hasMany(Followup::class, 'ref_parent');
    }

    public function latestFollowup()
    {
        return $this->hasOne(Followup::class, 'ref_parent')->latestOfMany();
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'lead_id');
    }
}