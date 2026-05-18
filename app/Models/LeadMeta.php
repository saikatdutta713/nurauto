<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeadMeta extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'lead_metas';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'ref_parent',
        'meta_key',
        'meta_value',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'ref_parent' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /**
     * Get the lead that owns this meta.
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'ref_parent');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'meta_value', 'id');
    }
}