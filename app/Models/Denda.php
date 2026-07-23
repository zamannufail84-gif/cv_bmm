<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Denda extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'denda';

    protected $primaryKey = 'id_denda';

    protected $fillable = [
        'peminjaman_id',
        'mekanik_id',
        'kondisi',
        'deskripsi',
        'nominal',
        'nominal_mekanik',
        'foto',
        'foto_mime',
        'status_validasi',
        'divalidasi_admin',
        'divalidasi_oleh',
        'divalidasi_at',
        'status_hapus',
        'diajukan_hapus_oleh',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_denda'] ?? null;
    }

    public function diajukanHapusOleh()
    {
        return $this->belongsTo(User::class, 'diajukan_hapus_oleh');
    }

    public function divalidasiOleh()
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh');
    }

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    public function pengajuan()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    public function mekanik()
    {
        return $this->belongsTo(User::class, 'mekanik_id', 'id_users');
    }
}
