<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'id_users';

    /**
     * Supaya kode lama yang masih pakai auth()->id(), auth()->user()->id,
     * $user->id, dst tetap jalan normal walau nama kolom asli di database
     * sekarang id_users. Laravel Auth & Sanctum sendiri sudah otomatis
     * menyesuaikan lewat getKeyName()/getKey(), tidak perlu diubah.
     */
    public function getIdAttribute()
    {
        return $this->attributes['id_users'] ?? null;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
        'otp_code',
        'otp_expired_at',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expired_at' => 'datetime',
        'is_verified' => 'boolean',
        'password' => 'hashed',
    ];
    public function testimoni()
    {
        return $this->hasMany(Testimoni::class, 'user_id');
    }
}