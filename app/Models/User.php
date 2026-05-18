<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uid',
        'name',
        'email',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    /**
     * Relationship: user has many metas.
     */
    public function metas()
    {
        return $this->hasMany(UserMeta::class, 'ref_parent', 'id');
    }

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
    public function setMeta(string $key, $value, $update = false, $status = 'active')
    {
        $data = [
            'meta_value'  => $value,
            'status'      => $status,
            'ref_parent'  => $this->id,
        ];

        if ($update) {
            $data['updated_by'] = auth()->id() ?? 0;
        } else {
            $data['created_by'] = auth()->id() ?? 0;
        }

        return $this->metas()->updateOrCreate(
            ['meta_key' => $key, 'ref_parent' => $this->id],
            $data
        );
    }

    /**
     * Get mobile attribute from meta.
     */
    public function getMobileAttribute()
    {
        return $this->getMeta('mobile');
    }

    /**
     * Set mobile attribute to meta.
     */
    public function setMobileAttribute($value)
    {
        $this->setMeta('mobile', $value);
    }

    public function brokers()
    {
        return $this->hasMany(Broker::class, 'created_by');
    }


    public function sendPasswordResetNotification($token)
    {
        try {
            Log::info('Custom ResetPasswordMail triggered for ' . $this->email, ['token' => $token]);

            Mail::to($this->getEmailForPasswordReset())
                ->send(new \App\Mail\ResetPasswordMail($token, $this));

            Log::info('Mail::send finished without exception');
        } catch (\Throwable $e) {
            Log::error('Mail send failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}