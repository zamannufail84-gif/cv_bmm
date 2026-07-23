<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\Pengajuan;

class ImageController extends Controller
{
    /**
     * Tampilkan gambar alat yang disimpan sebagai MEDIUMBLOB.
     */
    public function alat($id)
    {
        $alat = Alat::findOrFail($id);

        abort_if(empty($alat->gambar), 404);

        return response($alat->gambar)
            ->header('Content-Type', $alat->gambar_mime ?: 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Tampilkan foto bukti kerusakan pada data denda.
     */
    public function denda($id)
    {
        $denda = Denda::findOrFail($id);

        abort_if(empty($denda->foto), 404);

        return response($denda->foto)
            ->header('Content-Type', $denda->foto_mime ?: 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Tampilkan salah satu foto bukti status peminjaman.
     * $field harus salah satu dari: proses, dipinjam, pengecekan, pengembalian
     */
    public function peminjamanFoto($id, $field)
    {
        $kolomValid = ['proses', 'dipinjam', 'pengecekan', 'pengembalian'];

        abort_unless(in_array($field, $kolomValid), 404);

        $kolom = 'foto_' . $field;
        $kolomMime = $kolom . '_mime';

        $peminjaman = Peminjaman::findOrFail($id);

        abort_if(empty($peminjaman->{$kolom}), 404);

        return response($peminjaman->{$kolom})
            ->header('Content-Type', $peminjaman->{$kolomMime} ?: 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Tampilkan/unduh file surat pengajuan (bisa jpg/pdf/docx).
     */
    public function pengajuanSurat($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        abort_if(empty($pengajuan->surat), 404);

        return response($pengajuan->surat)
            ->header('Content-Type', $pengajuan->surat_mime ?: 'application/octet-stream')
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
