<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Peminjaman;
use App\Models\Alat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    // ================== ADMIN ==================

    public function index()
    {
        $data = Pengajuan::with(['user', 'alat'])->latest()->get();

        return view('admin.pengajuan.index', compact('data'));
    }

    public function storePeminjaman(Request $request)
    {
        DB::transaction(function () use ($request) {

            $pengajuan = Pengajuan::with(['user', 'alat'])
                ->findOrFail($request->pengajuan_id);

            $alat = Alat::findOrFail($request->alat_id);

            if ($alat->stok <= 0) {
                throw new \Exception('Stok alat habis');
            }

            Peminjaman::create([
                'pengajuan_id' => $request->pengajuan_id,
                'user_id' => $request->user_id,
                'alat_id' => $request->alat_id,
                'tgl_pinjam' => $request->tgl_pinjam,
                'tgl_kembali' => $request->tgl_kembali,
                'status' => 'diproses'
            ]);

            $alat->decrement('stok');

            $pengajuan->update([
                'status' => 'disetujui'
            ]);

            $nomor = $pengajuan->user->no_hp ?? null;

            if ($nomor) {
                $nomor = $this->formatNomorWhatsapp($nomor);

                $pesan =
                    "Halo {$pengajuan->user->name}, pengajuan peminjaman alat Anda telah DISETUJUI.\n\n" .
                    "Nama Alat: " . ($pengajuan->alat->nama_alat ?? '-') . "\n" .
                    "Tanggal Pinjam: {$request->tgl_pinjam}\n" .
                    "Tanggal Kembali: {$request->tgl_kembali}\n" .
                    "Status: Diproses\n\n" .
                    "Silakan menunggu proses selanjutnya dari mekanik.\n\n" .
                    "CV Bio Mitra Mandiri";

                $this->kirimWhatsapp($nomor, $pesan);
            }
        });

        return back()->with('success', 'Pengajuan disetujui dan WhatsApp dikirim ke peminjam');
    }
    
    public function lihatSurat($id)
    {
        $data = Pengajuan::findOrFail($id);

        if (!$data->surat) {
            abort(404, 'File surat tidak tersedia');
        }

        return response($data->surat)
            ->header('Content-Type', $data->surat_mime)
            ->header('Content-Disposition', 'inline');
    }

    public function konfirmasiAdmin($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'dikonfirmasi_mekanik') {

            $peminjaman->status = 'selesai';
            $peminjaman->save();

            $alat = Alat::find($peminjaman->alat_id);

            if ($alat) {
                $alat->increment('stok');
            }
        }

        return back()->with('success', 'Pengembalian selesai');
    }
    public function setujuiPerpanjangan($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        if ($peminjaman->status_perpanjangan != 'diajukan') {
            return back()->with('error', 'Tidak ada pengajuan perpanjangan yang perlu disetujui.');
        }

        $peminjaman->update([
            'tgl_kembali' => $peminjaman->tgl_kembali_baru,
            'status_perpanjangan' => 'disetujui',
            'jumlah_perpanjangan' => ($peminjaman->jumlah_perpanjangan ?? 0) + 1,
        ]);

        $nomor = $peminjaman->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$peminjaman->user->name}, pengajuan perpanjangan peminjaman Anda DISETUJUI.\n\n" .
                "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Kembali Baru: {$peminjaman->tgl_kembali}\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with('success', 'Perpanjangan disetujui');
    }

    public function tolakPerpanjangan($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        if ($peminjaman->status_perpanjangan != 'diajukan') {
            return back()->with('error', 'Tidak ada pengajuan perpanjangan yang perlu ditolak.');
        }

        $peminjaman->update([
            'status_perpanjangan' => 'ditolak',
        ]);

        $nomor = $peminjaman->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$peminjaman->user->name}, mohon maaf pengajuan perpanjangan peminjaman Anda DITOLAK.\n\n" .
                "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Kembali: {$peminjaman->tgl_kembali}\n\n" .
                "Silakan hubungi admin untuk informasi lebih lanjut.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with('success', 'Perpanjangan ditolak');
    }

    public function tolak($id)
    {
        $pengajuan = Pengajuan::with(['user', 'alat'])->findOrFail($id);

        $pengajuan->update([
            'status' => 'ditolak'
        ]);

        $nomor = $pengajuan->user->no_hp ?? null;

        if ($nomor) {
            $nomor = $this->formatNomorWhatsapp($nomor);

            $pesan =
                "Halo {$pengajuan->user->name}, mohon maaf pengajuan peminjaman alat Anda DITOLAK.\n\n" .
                "Nama Alat: " . ($pengajuan->alat->nama_alat ?? '-') . "\n" .
                "Tanggal Pinjam: {$pengajuan->tgl_pinjam}\n" .
                "Tanggal Kembali: {$pengajuan->tgl_kembali}\n" .
                "Status: Ditolak\n\n" .
                "Silakan hubungi admin untuk informasi lebih lanjut.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with('success', 'Pengajuan ditolak dan WhatsApp dikirim ke peminjam');
    }

    // ================== USER ==================

    public function userPengajuan()
    {
        $pengajuan = Pengajuan::with('alat')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.pengajuan', compact('pengajuan'));
    }

    public function peminjamanUser()
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['diproses', 'dipinjam'])
            ->latest()
            ->get();

        return view('user.peminjaman', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'surat' => 'required|file',
            'tgl_pinjam' => 'required',
            'tgl_kembali' => 'required',
        ]);

        $file = $request->file('surat');

        Pengajuan::create([
            'user_id' => auth()->id(),
            'alat_id' => $request->alat_id,

            'surat' => file_get_contents($file->getRealPath()),
            'surat_mime' => $file->getMimeType(),

            'keterangan' => $request->keterangan,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status' => 'menunggu'
        ]);

        return back()->with('success', 'Pengajuan dikirim');
    }

    public function create(Request $request)
    {
        $alat = null;

        if ($request->alat_id) {
            $alat = Alat::findOrFail($request->alat_id);
        }

        return view('pengajuan.create', compact('alat'));
    }

    public function ajukanPerpanjangan(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        if ($peminjaman->user_id != auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status != 'dipinjam') {
            return back()->with('error', 'Perpanjangan hanya bisa diajukan saat alat sedang dipinjam.');
        }

        $batasMulai = Carbon::parse($peminjaman->tgl_kembali)->subDay()->startOfDay();

        if (now()->startOfDay()->lt($batasMulai)) {
            return back()->with('error', 'Perpanjangan baru bisa diajukan mulai H-1 sebelum tanggal kembali (' . $batasMulai->format('d M Y') . ').');
        }

        if ($peminjaman->status_perpanjangan == 'diajukan') {
            return back()->with('error', 'Pengajuan perpanjangan sebelumnya masih menunggu konfirmasi admin.');
        }

        $request->validate([
            'tgl_perpanjangan' => 'required|date|after:today',
            'catatan_perpanjangan' => 'nullable|string|max:500',
        ], [
            'tgl_perpanjangan.required' => 'Tanggal perpanjangan wajib diisi.',
            'tgl_perpanjangan.after' => 'Tanggal perpanjangan harus setelah hari ini.',
        ]);

        $peminjaman->update([
            'status_perpanjangan' => 'diajukan',
            'tgl_kembali_baru' => $request->tgl_perpanjangan,
            'alasan_perpanjangan' => $request->catatan_perpanjangan,
        ]);

        return back()->with('success', 'Pengajuan perpanjangan dikirim dan menunggu konfirmasi admin.');
    }

    public function ajukanKembali($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        if ($peminjaman->user_id != auth()->id()) {
            abort(403);
        }

        $peminjaman->status = 'menunggu_konfirmasi_mekanik';
        $peminjaman->save();

        $mekanik = User::where('role', 'mekanik')->get();

        foreach ($mekanik as $m) {
            $nomor = $m->no_hp ?? null;

            if ($nomor) {
                $nomor = $this->formatNomorWhatsapp($nomor);

                $pesan = "Halo {$m->name}, user {$peminjaman->user->name} telah mengajukan pengembalian alat {$peminjaman->alat->nama_alat}. Silakan lakukan pengecekan alat.";

                $this->kirimWhatsapp($nomor, $pesan);
            }
        }

        return back()->with('success', 'Pengembalian diajukan dan notifikasi WhatsApp dikirim ke mekanik');
    }

    // ================== MEKANIK ==================

    public function konfirmasiMekanik($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'menunggu_konfirmasi_mekanik') {
            $peminjaman->status = 'dikonfirmasi_mekanik';
            $peminjaman->save();
        }

        return back()->with('success', 'Dikonfirmasi mekanik');
    }

   public function gambarPeminjaman($id, $jenis)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Mapping dari nama di URL -> nama kolom asli di database
        $mapKolom = [
            'proses'       => 'foto_proses',
            'dipinjam'     => 'foto_dipinjam',
            'pengecekan'   => 'foto_pengecekan',
            'pengembalian' => 'foto_pengembalian',
        ];

        if (!isset($mapKolom[$jenis])) {
            abort(404, 'Jenis gambar tidak valid: ' . $jenis);
        }

        $kolom = $mapKolom[$jenis];
        $value = $peminjaman->$kolom;

        if (!$value) {
            abort(404, 'Gambar tidak tersedia untuk jenis: ' . $jenis);
        }

        $kolomMime = $kolom . '_mime';
        $mime = $peminjaman->$kolomMime ?? 'image/jpeg';

        return response($value)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline');
    }
    // ================== RIWAYAT ==================

    public function riwayat()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('user_id', auth()->id())
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('user.riwayat', compact('riwayat'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'selesai';
        $peminjaman->save();

        $alat = Alat::find($peminjaman->alat_id);

        if ($alat) {
            $alat->increment('stok');
        }

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    // ================== WHATSAPP ==================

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
