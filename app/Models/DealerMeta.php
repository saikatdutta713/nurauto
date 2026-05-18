<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealerMeta extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }
}
