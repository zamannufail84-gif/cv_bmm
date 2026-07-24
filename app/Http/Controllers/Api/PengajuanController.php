<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PengajuanController extends Controller
{
    /**
     * Semua pengajuan milik user yang login, terbaru dulu.
     * Ini yang dipanggil halaman "Pengajuan" di app Flutter --
     * setara fungsi userPengajuan() di web.
     */
    public function index(Request $request)
    {
        $pengajuan = Pengajuan::with('alat:id_alat,nama_alat')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($pengajuan);
    }

    /**
     * Ajukan peminjaman baru. Wajib upload file surat (multipart/form-data),
     * sama seperti alur web (PengajuanController@store).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alat_id' => 'required|exists:alat,id_alat',
            'surat' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $file = $request->file('surat');

        $pengajuan = Pengajuan::create([
            'user_id' => $request->user()->id,
            'alat_id' => $request->alat_id,
            'surat' => file_get_contents($file->getRealPath()),
            'surat_mime' => $file->getMimeType(),
            'keterangan' => $request->keterangan,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'message' => 'Pengajuan berhasil dikirim.',
            'pengajuan' => $pengajuan->load('alat:id_alat,nama_alat'),
        ], 201);
    }

    /**
     * Detail satu pengajuan milik user yang login.
     */
    public function show(Request $request, $id)
    {
        $pengajuan = Pengajuan::with('alat:id_alat,nama_alat')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($pengajuan);
    }
}