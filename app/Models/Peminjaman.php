<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $primaryKey = 'id_peminjaman';
    protected $hidden = ['surat'];

    protected $casts = [
        'harga' => 'integer',
        'hari_telat' => 'integer',
        'denda_telat' => 'integer',
    ];

    protected $fillable = [
        'pengajuan_id',
        'user_id',
        'alat_id',
        'tgl_pinjam',
        'tgl_kembali',
        'harga',
        'hari_telat',
        'denda_telat',
        'foto_proses',
        'foto_proses_mime',
        'foto_dipinjam',
        'foto_dipinjam_mime',
        'foto_pengecekan',
        'foto_pengecekan_mime',
        'foto_pengembalian',
        'foto_pengembalian_mime',
        'status',
        'tgl_kembali_baru',
        'status_perpanjangan',
        'alasan_perpanjangan',
        'jumlah_perpanjangan',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_peminjaman'] ?? null;
    }

    /**
     * Peminjaman dianggap terlambat kalau tanggal kembali sudah lewat
     * dan statusnya masih aktif dipinjam (belum dikembalikan/selesai).
     */
    public function getSudahTelatAttribute(): bool
    {
        return $this->tgl_kembali
            && now()->startOfDay()->gt(\Carbon\Carbon::parse($this->tgl_kembali)->startOfDay())
            && in_array($this->status, ['dipinjam', 'diproses']);
    }

    /**
     * Bisa mengajukan perpanjangan kalau sudah telat dan belum ada
     * pengajuan perpanjangan yang masih menunggu.
     */
    public function getBisaPerpanjangAttribute(): bool
    {
        $batasMulai = \Carbon\Carbon::parse($this->tgl_kembali)->subDay()->startOfDay();
        $sudahMasukPeriode = now()->startOfDay()->gte($batasMulai);

        return $sudahMasukPeriode && is_null($this->status_perpanjangan);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id', 'id_alat');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class, 'peminjaman_id', 'id_peminjaman');
    }
}
