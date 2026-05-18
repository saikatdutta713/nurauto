<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'uid',
        'title',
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
     * Relationship: Task has many metas.
     */
    public function metas()
    {
        return $this->hasMany(TaskMeta::class, 'ref_parent');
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
            [
                'meta_value' => $value,
                'status' => $status,
                'created_by' => Auth::id() ?? 0,
                'updated_by' => Auth::id() ?? 0,
            ]
        );
    }

    public function assignedByUser()
    {
        return User::find($this->getMeta('assigned_by'));
    }

    public function assignedToUser()
    {
        return User::find($this->getMeta('assigned_to'));
    }
    public function brokers()
    {
        $ids = $this->getMeta('brokers') ?? [];

        // Normalize to array
        if (!is_array($ids)) {
            $decoded = json_decode($ids, true);
            $ids = $decoded ?: [];
        }

        // Debug log
        Log::info('Broker IDs for Task ID ' . $this->id, ['ids' => $ids]);

        $users = Broker::whereIn('id', $ids)->get();

        // Debug log
        Log::info('Broker Users for Task ID ' . $this->id, $users->toArray());

        return $users;
    }


    public function brokerNames()
    {
        return $this->brokers()->pluck('name')->toArray();
    }
}