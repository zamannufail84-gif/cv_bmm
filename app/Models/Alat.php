<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat';

    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'nama_alat',
        'deskripsi',
        'stok',
        'harga_sewa',
        'gambar',
        'gambar_mime',
    ];

    /**
     * Supaya kode lama yang masih pakai $alat->id tetap jalan normal,
     * walau nama kolom asli di database sekarang id_alat.
     */
    public function getIdAttribute()
    {
        return $this->attributes['id_alat'] ?? null;
    }
}
