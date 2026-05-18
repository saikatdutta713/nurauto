<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMeta extends Model
{
    use HasFactory;

    protected $table = 'user_metas';   // explicitly define table

    protected $fillable = [
        'ref_parent',
        'meta_key',
        'meta_value',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * Relationship: each meta belongs to one user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'ref_parent', 'id');
    }
}