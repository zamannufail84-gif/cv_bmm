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

    // ================== ADMIN ==================
    // Versi API dari halaman "Peminjaman Aktif" milik admin (Gambar 3.44 /
    // 4.22 di laporan akhir) -- admin memantau seluruh peminjaman yang
    // sedang berlangsung dan memvalidasi pengajuan perpanjangan waktu
    // peminjaman yang diajukan peminjam.

    /**
     * Seluruh peminjaman yang belum selesai, dari semua peminjam,
     * terbaru dulu. Dipakai halaman "Peminjaman Aktif" di app Flutter
     * admin.
     */
    public function adminIndex()
    {
        $peminjaman = Peminjaman::with(['alat:id_alat,nama_alat', 'user:id_users,name,no_hp'])
            ->whereNotIn('status', ['selesai'])
            ->latest()
            ->get();

        return response()->json($peminjaman);
    }

    /**
     * Admin menyetujui pengajuan perpanjangan: tanggal kembali diganti
     * dengan tanggal kembali baru yang diajukan peminjam, status
     * perpanjangan jadi "disetujui", lalu kirim WhatsApp ke peminjam.
     */
    public function setujuiPerpanjangan($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        if ($peminjaman->status_perpanjangan !== 'diajukan') {
            return response()->json([
                'message' => 'Tidak ada pengajuan perpanjangan yang menunggu konfirmasi untuk peminjaman ini.',
            ], 422);
        }

        $peminjaman->update([
            'tgl_kembali' => $peminjaman->tgl_kembali_baru,
            'status_perpanjangan' => 'disetujui',
        ]);

        $nomor = $peminjaman->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$peminjaman->user->name}, pengajuan perpanjangan waktu peminjaman Anda telah DISETUJUI.\n\n" .
                "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Kembali Baru: {$peminjaman->tgl_kembali}\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return response()->json([
            'message' => 'Perpanjangan disetujui dan WhatsApp dikirim ke peminjam.',
            'peminjaman' => $peminjaman->fresh(),
        ]);
    }

    /**
     * Admin menolak pengajuan perpanjangan, dengan alasan opsional yang
     * disertakan pada notifikasi WhatsApp ke peminjam. Tanggal kembali
     * lama tidak berubah.
     */
    public function tolakPerpanjangan(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        if ($peminjaman->status_perpanjangan !== 'diajukan') {
            return response()->json([
                'message' => 'Tidak ada pengajuan perpanjangan yang menunggu konfirmasi untuk peminjaman ini.',
            ], 422);
        }

        $keterangan = $request->input('keterangan');

        $peminjaman->update([
            'status_perpanjangan' => 'ditolak',
        ]);

        $nomor = $peminjaman->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$peminjaman->user->name}, mohon maaf pengajuan perpanjangan waktu peminjaman Anda DITOLAK.\n\n" .
                "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Kembali: {$peminjaman->tgl_kembali}\n" .
                ($keterangan ? "Alasan: {$keterangan}\n\n" : "\n") .
                "Silakan hubungi admin untuk informasi lebih lanjut.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return response()->json([
            'message' => 'Perpanjangan ditolak dan WhatsApp dikirim ke peminjam.',
            'peminjaman' => $peminjaman->fresh(),
        ]);
    }

    // ================== WHATSAPP ==================
    // Sengaja diduplikasi dari Controllers\PengajuanController (lihat
    // Api\PengajuanController) supaya konsisten dengan pola yang sudah
    // dipakai di controller-controller lain pada project ini.

    private function formatNomorWhatsapp($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (substr($nomor, 0, 1) == '0') {
            $nomor = '62' . substr($nomor, 1);
        }

        return $nomor;
    }

    private function kirimWhatsapp($nomor, $pesan)
    {
        $token = env('FONNTE_TOKEN');

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $nomor,
                'message' => $pesan,
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: $token"
            ],
        ]);

        $response = curl_exec($curl);

        curl_close($curl);

        return $response;
    }
}