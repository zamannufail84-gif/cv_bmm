<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $primaryKey = 'id_pengajuan';
    protected $hidden = ['surat'];

    protected $fillable = [
        'user_id',
        'alat_id',
        'tgl_pinjam',
        'tgl_kembali',
        'surat',
        'surat_mime',
        'status',
        'keterangan',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_pengajuan'] ?? null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class, 'peminjaman_id');
    }
}
