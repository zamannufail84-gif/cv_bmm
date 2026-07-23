<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'testimoni';

    protected $primaryKey = 'id_testimoni';

    protected $fillable = [
        'user_id',
        'rating',
        'pesan'
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_testimoni'] ?? null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}