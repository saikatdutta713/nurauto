<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FollowupMeta extends Model
{
    use HasFactory;

    protected $table = 'followup_metas';

    protected $fillable = [
        'ref_parent',
        'meta_key',
        'meta_value',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'ref_parent' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    public function followup()
    {
        return $this->belongsTo(Followup::class, 'ref_parent');
    }
}