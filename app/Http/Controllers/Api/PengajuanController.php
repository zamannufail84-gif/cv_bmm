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

    // ================== ADMIN ==================
    // Versi API dari halaman "Verifikasi Pengajuan Peminjaman" milik admin
    // (setara app\Http\Controllers\PengajuanController versi web, tapi
    // balikin JSON untuk dikonsumsi app Flutter, bukan render Blade).

    /**
     * Semua pengajuan dari seluruh peminjam, terbaru dulu. Dipakai
     * halaman "Verifikasi Pengajuan" di app Flutter admin.
     */
    public function adminIndex()
    {
        $pengajuan = Pengajuan::with(['alat:id_alat,nama_alat', 'user:id_users,name,no_hp'])
            ->latest()
            ->get();

        return response()->json($pengajuan);
    }

    /**
     * Admin menyetujui pengajuan: bikin record Peminjaman baru dari data
     * pengajuan yang sudah ada (alat, tanggal), kurangi stok alat, ubah
     * status pengajuan jadi "disetujui", lalu kirim WhatsApp ke peminjam.
     * Setara PengajuanController@storePeminjaman versi web, tapi tidak
     * perlu admin input ulang alat/tanggal karena sudah ada di pengajuan.
     */
    public function setujui($id)
    {
        $pengajuan = Pengajuan::with(['user', 'alat'])->findOrFail($id);

        if ($pengajuan->status !== 'menunggu') {
            return response()->json([
                'message' => 'Pengajuan ini sudah diproses sebelumnya.',
            ], 422);
        }

        if (($pengajuan->alat->stok ?? 0) <= 0) {
            return response()->json([
                'message' => 'Stok alat habis, tidak bisa menyetujui pengajuan ini.',
            ], 422);
        }

        \DB::transaction(function () use ($pengajuan) {
            \App\Models\Peminjaman::create([
                'pengajuan_id' => $pengajuan->id_pengajuan,
                'user_id' => $pengajuan->user_id,
                'alat_id' => $pengajuan->alat_id,
                'tgl_pinjam' => $pengajuan->tgl_pinjam,
                'tgl_kembali' => $pengajuan->tgl_kembali,
                'status' => 'diproses',
            ]);

            $pengajuan->alat->decrement('stok');

            $pengajuan->update(['status' => 'disetujui']);
        });

        $nomor = $pengajuan->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$pengajuan->user->name}, pengajuan peminjaman alat Anda telah DISETUJUI.\n\n" .
                "Nama Alat: " . ($pengajuan->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Pinjam: {$pengajuan->tgl_pinjam}\n" .
                "Tanggal Kembali: {$pengajuan->tgl_kembali}\n" .
                "Status: Diproses\n\n" .
                "Silakan menunggu proses selanjutnya dari mekanik.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return response()->json([
            'message' => 'Pengajuan disetujui dan WhatsApp dikirim ke peminjam.',
            'pengajuan' => $pengajuan->fresh()->load('alat:id_alat,nama_alat'),
        ]);
    }

    /**
     * Admin menolak pengajuan, dengan alasan/keterangan opsional yang
     * disertakan pada notifikasi WhatsApp ke peminjam. Setara
     * PengajuanController@tolak versi web.
     */
    public function tolak(Request $request, $id)
    {
        $pengajuan = Pengajuan::with(['user', 'alat'])->findOrFail($id);

        if ($pengajuan->status !== 'menunggu') {
            return response()->json([
                'message' => 'Pengajuan ini sudah diproses sebelumnya.',
            ], 422);
        }

        $keterangan = $request->input('keterangan');

        $pengajuan->update([
            'status' => 'ditolak',
            'keterangan' => $keterangan ?: $pengajuan->keterangan,
        ]);

        $nomor = $pengajuan->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$pengajuan->user->name}, mohon maaf pengajuan peminjaman alat Anda DITOLAK.\n\n" .
                "Nama Alat: " . ($pengajuan->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Pinjam: {$pengajuan->tgl_pinjam}\n" .
                "Tanggal Kembali: {$pengajuan->tgl_kembali}\n" .
                ($keterangan ? "Alasan: {$keterangan}\n\n" : "\n") .
                "Silakan hubungi admin untuk informasi lebih lanjut.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return response()->json([
            'message' => 'Pengajuan ditolak dan WhatsApp dikirim ke peminjam.',
            'pengajuan' => $pengajuan->fresh(),
        ]);
    }

    /**
     * Stream file surat pengajuan (gambar/PDF) untuk ditampilkan di app.
     * Ada di dalam group auth:sanctum (lihat routes/api.php) supaya tidak
     * sembarang orang bisa lihat dokumen pribadi peminjam.
     */
    public function surat($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!$pengajuan->surat) {
            abort(404, 'File surat tidak tersedia');
        }

        return response($pengajuan->surat)
            ->header('Content-Type', $pengajuan->surat_mime)
            ->header('Content-Disposition', 'inline');
    }

    /**
     * Buat link sementara (signed URL, berlaku 15 menit) ke surat
     * pengajuan. Dipakai app Flutter untuk membuka surat yang BUKAN
     * gambar (PDF/Word) lewat browser/aplikasi luar, karena browser
     * eksternal tidak bisa membawa header Authorization seperti request
     * biasa di dalam app.
     */
    public function suratLink($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!$pengajuan->surat) {
            abort(404, 'File surat tidak tersedia');
        }

        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'pengajuan.surat.terbuka',
            now()->addMinutes(15),
            ['id' => $id],
        );

        return response()->json([
            'url' => $url,
            'mime' => $pengajuan->surat_mime,
        ]);
    }

    /**
     * Endpoint publik (di luar auth:sanctum) yang hanya bisa diakses
     * lewat URL bertanda tangan dari suratLink() di atas. Middleware
     * 'signed' otomatis menolak kalau tanda tangannya salah/sudah lewat
     * 15 menit, jadi tetap aman walau tidak ada Bearer token.
     */
    public function suratTerbuka($id)
    {
        return $this->surat($id);
    }

    // ================== WHATSAPP ==================
    // Sengaja diduplikasi dari Controllers\PengajuanController (bukan
    // di-share lewat trait/service) supaya konsisten dengan pola yang
    // sudah dipakai di controller-controller lain pada project ini.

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