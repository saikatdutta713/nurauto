<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function metas()
    {
        return $this->hasMany(BookingMeta::class);
    }

    public function getMeta($key, $default = null)
    {
        $meta = $this->metas->where('meta_key', $key)->first();
        return $meta ? $meta->meta_value : $default;
    }

    public function setMeta($key, $value)
    {
        return $this->metas()->updateOrCreate(
            ['meta_key' => $key],
            ['meta_value' => $value, 'created_by' => auth()->id() ?? 0, 'updated_by' => auth()->id() ?? 0]
        );
    }
}
