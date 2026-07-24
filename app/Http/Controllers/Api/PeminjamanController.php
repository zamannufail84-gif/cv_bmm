<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Peminjaman aktif milik user yang login (diproses / dipinjam / dsb,
     * sama seperti PengajuanController@peminjamanUser di web).
     */
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('alat:id_alat,nama_alat')
            ->where('user_id', $request->user()->id)
            ->whereNotIn('status', ['selesai'])
            ->latest()
            ->get();

        return response()->json($peminjaman);
    }

    /**
     * Riwayat peminjaman yang sudah selesai.
     */
    public function riwayat(Request $request)
    {
        $riwayat = Peminjaman::with('alat:id_alat,nama_alat')
            ->where('user_id', $request->user()->id)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return response()->json($riwayat);
    }

    /**
     * Detail satu peminjaman milik user yang login.
     */
    public function show(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('alat:id_alat,nama_alat')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($peminjaman);
    }

    /**
     * User mengajukan pengembalian alat -> menunggu konfirmasi mekanik.
     */
    public function ajukanKembali(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->user_id != $request->user()->id) {
            abort(403, 'Bukan peminjaman milik Anda.');
        }

        $peminjaman->status = 'menunggu_konfirmasi_mekanik';
        $peminjaman->save();

        return response()->json([
            'message' => 'Pengembalian diajukan, menunggu konfirmasi mekanik.',
            'peminjaman' => $peminjaman,
        ]);
    }

    /**
     * User mengajukan perpanjangan waktu pinjam.
     */
    public function ajukanPerpanjangan(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        if ($peminjaman->user_id != $request->user()->id) {
            abort(403, 'Bukan peminjaman milik Anda.');
        }

        if ($peminjaman->status != 'dipinjam') {
            return response()->json([
                'message' => 'Perpanjangan hanya bisa diajukan saat alat sedang dipinjam.',
            ], 422);
        }

        $batasMulai = Carbon::parse($peminjaman->tgl_kembali)->subDay()->startOfDay();

        if (now()->startOfDay()->lt($batasMulai)) {
            return response()->json([
                'message' => 'Perpanjangan baru bisa diajukan mulai H-1 sebelum tanggal kembali ('
                    . $batasMulai->format('d M Y') . ').',
            ], 422);
        }

        if ($peminjaman->status_perpanjangan == 'diajukan') {
            return response()->json([
                'message' => 'Pengajuan perpanjangan sebelumnya masih menunggu konfirmasi admin.',
            ], 422);
        }

        $request->validate([
            'tgl_perpanjangan' => 'required|date|after:today',
            'catatan_perpanjangan' => 'nullable|string|max:500',
        ]);

        $peminjaman->update([
            'status_perpanjangan' => 'diajukan',
            'tgl_kembali_baru' => $request->tgl_perpanjangan,
            'alasan_perpanjangan' => $request->catatan_perpanjangan,
        ]);

        return response()->json([
            'message' => 'Pengajuan perpanjangan dikirim, menunggu konfirmasi admin.',
            'peminjaman' => $peminjaman,
        ]);
    }
}