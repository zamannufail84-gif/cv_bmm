<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alat;

class AlatController extends Controller
{
    /**
     * Daftar semua alat yang bisa dipinjam, beserta stoknya.
     */
    public function index()
    {
        $alat = Alat::select('id_alat', 'nama_alat', 'deskripsi', 'stok', 'harga_sewa')
            ->orderBy('nama_alat')
            ->get();

        return response()->json($alat);
    }

    /**
     * Detail satu alat.
     */
    public function show($id)
    {
        $alat = Alat::select('id_alat', 'nama_alat', 'deskripsi', 'stok', 'harga_sewa')
            ->findOrFail($id);

        return response()->json($alat);
    }

    /**
     * Ambil gambar alat (binary, disimpan di kolom `gambar`).
     */
    public function gambar($id)
    {
        $alat = Alat::findOrFail($id);

        if (!$alat->gambar) {
            abort(404, 'Gambar tidak tersedia');
        }

        return response($alat->gambar)
            ->header('Content-Type', $alat->gambar_mime ?? 'image/jpeg')
            ->header('Content-Disposition', 'inline');
    }
}