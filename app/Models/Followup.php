<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Followup extends Model
{
    use HasFactory;

    protected $table = 'followups';

    protected $fillable = [
        'uid',
        'ref_parent',
        'rating',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'uid' => 'string',
        'ref_parent' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /**
     * Relationship: Followup belongs to a Lead.
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'ref_parent');
    }

    /**
     * Relationship: Followup has many metas.
     */
    public function metas()
    {
        return $this->hasMany(FollowupMeta::class, 'ref_parent');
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

    /**
     * Creator relationship (user who created followup).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeTodayDealFinal($query)
    {
        return $query->where('status', 'deal_final')
            ->where(function ($q) {
                $q->whereDate('created_at', now()->toDateString())
                    ->orWhereDate('updated_at', now()->toDateString());
            });
    }

    public function scopeTodayDealFinalByUser($query, $userId = null)
    {
        $userId = $userId ?? Auth::id();

        return $query->where('status', 'deal_final')
            ->where(function ($q) {
                $q->whereDate('created_at', now()->toDateString())
                ->orWhereDate('updated_at', now()->toDateString());
            })
            ->whereHas('lead', function ($q) use ($userId) {
                $q->where('created_by', $userId);
            });
    }       

    public function scopeTodayDealCancel($query)
    {
        return $query->where('status', 'deal_cancel')
            ->where(function ($q) {
                $q->whereDate('created_at', now()->toDateString())
                    ->orWhereDate('updated_at', now()->toDateString());
            });
    }

    public function scopeTodayCreated($query)
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    public function scopeTodayOverdue($query)
    {
        return $query->where('status', 'over_due')
            ->where(function ($q) {
                $q->whereDate('created_at', now()->toDateString())
                    ->orWhereDate('updated_at', now()->toDateString());
            });
    }
}