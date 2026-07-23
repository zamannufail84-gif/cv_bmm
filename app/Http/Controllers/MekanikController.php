<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Denda;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MekanikController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['user', 'alat', 'denda'])
            ->latest()
            ->get();

        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $diproses = Peminjaman::where('status', 'diproses')->count();

        $selesai = Peminjaman::where('status', 'selesai')->count();

        $pengembalianDiajukan = Peminjaman::where('status', 'menunggu_konfirmasi_mekanik')
            ->count();

        $totalAlat = Alat::sum('stok');

        $bermasalah = Denda::whereIn('kondisi', [
                'rusak_ringan',
                'rusak_berat'
            ])
            ->whereIn('status_validasi', [
                'pending',
                'rusak',
                'perbaikan'
            ])
            ->count();

        return view('mekanik.dashboard', compact(
            'data',
            'dipinjam',
            'diproses',
            'selesai',
            'bermasalah',
            'pengembalianDiajukan',
            'totalAlat'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $data = Peminjaman::with(['user', 'alat', 'denda'])->findOrFail($id);

        $request->validate([
            'status' => 'required|in:diproses,dipinjam,selesai',
            'harga'  => 'required',
            'bukti'  => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'penanggung_jawab' => 'nullable|string|max:100',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',

            'harga.required'  => 'Harga wajib diisi.',

            'bukti.required'  => 'Foto bukti wajib diupload sebelum update status.',
            'bukti.image'     => 'File bukti harus berupa gambar.',
            'bukti.mimes'     => 'Foto bukti harus berformat JPG, JPEG, atau PNG.',
            'bukti.max'       => 'Ukuran foto bukti maksimal 10MB.',
        ]);

        $statusSebelumnya = $data->status;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI ALUR STATUS
        |--------------------------------------------------------------------------
        | Tujuannya agar mekanik tidak bisa lompat proses sembarangan.
        */
        if ($request->status == 'dipinjam' && $statusSebelumnya != 'diproses') {
            return back()->with(
                'error',
                'Status hanya bisa diubah ke dipinjam jika status sebelumnya diproses.'
            );
        }

        if ($request->status == 'selesai' && $statusSebelumnya != 'menunggu_update_selesai') {
            return back()->with(
                'error',
                'Status selesai hanya bisa dilakukan setelah pengembalian diperiksa mekanik.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL HARGA
        |--------------------------------------------------------------------------
        */
        $harga = preg_replace('/[^0-9]/', '', $request->harga ?? 0);
        $harga = $harga ? (int) $harga : 0;

        /*
        |--------------------------------------------------------------------------
        | UPLOAD BUKTI FOTO WAJIB
        |--------------------------------------------------------------------------
        */
        $fileBukti = $request->file('bukti');
        $buktiBinary = file_get_contents($fileBukti->getRealPath());
        $buktiMime = $fileBukti->getMimeType();

        if ($request->status == 'diproses') {
            $data->foto_proses = $buktiBinary;
            $data->foto_proses_mime = $buktiMime;

        } elseif ($request->status == 'dipinjam') {
            $data->foto_dipinjam = $buktiBinary;
            $data->foto_dipinjam_mime = $buktiMime;

        } elseif ($request->status == 'selesai') {
            $data->foto_pengembalian = $buktiBinary;
            $data->foto_pengembalian_mime = $buktiMime;
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN STATUS DAN HARGA
        |--------------------------------------------------------------------------
        | PPN belum dihitung jika status belum selesai.
        */
        $data->status = $request->status;
        $data->harga = $harga;

        if ($request->status != 'selesai') {
            $data->ppn = 0;
            $data->total_pembayaran = 0;
        }

        $data->save();

        $data->load(['user', 'alat', 'denda']);

        /*
        |--------------------------------------------------------------------------
        | JIKA STATUS SELESAI
        |--------------------------------------------------------------------------
        | PPN 11%, total pembayaran, invoice, dan WhatsApp baru dikirim di sini.
        */
        if ($request->status == 'selesai') {

            if ($statusSebelumnya != 'selesai' && $data->alat) {
                $data->alat->increment('stok');
            }

            $dendaTelat = $data->denda_telat ?? 0;
            $hariTelat = $data->hari_telat ?? 0;
            $dendaKerusakan = $data->denda->nominal ?? 0;
            $kerusakan = $data->denda->deskripsi ?? '-';

            $ppn = $harga * 11 / 100;
            $totalPembayaran = $harga + $ppn + $dendaTelat + $dendaKerusakan;

            $data->ppn = $ppn;
            $data->total_pembayaran = $totalPembayaran;
            $data->save();

            $penanggungJawab = $request->penanggung_jawab ?: '(...........................)';
            $dicetakOleh = auth()->user()->name ?? '(...........................)';

            $pdf = Pdf::loadView('invoice.final', [
                'peminjaman'       => $data,
                'harga'            => $harga,
                'ppn'              => $ppn,
                'dendaTelat'       => $dendaTelat,
                'dendaKerusakan'   => $dendaKerusakan,
                'hariTelat'        => $hariTelat,
                'totalPembayaran'  => $totalPembayaran,
                'kerusakan'        => $kerusakan,
                'penanggungJawab'  => $penanggungJawab,
                'dicetakOleh'      => $dicetakOleh,
            ]);

            $namaFile = 'invoice-final-' . $data->id . '.pdf';

            Storage::disk('public')->put(
                'invoice/' . $namaFile,
                $pdf->output()
            );

            $linkInvoice = asset('storage/invoice/' . $namaFile);

            if ($data->user && $data->user->no_hp) {
                $nomor = $this->formatNomorWhatsapp($data->user->no_hp);

                $pesan =
                    "Halo {$data->user->name}, transaksi peminjaman alat telah SELESAI.\n\n" .
                    "Nama Alat: " . ($data->alat->nama_alat ?? '-') . "\n" .
                    "Harga Sewa: Rp " . number_format($harga, 0, ',', '.') . "\n" .
                    "PPN 11%: Rp " . number_format($ppn, 0, ',', '.') . "\n" .
                    "Terlambat: {$hariTelat} hari\n" .
                    "Denda Telat: Rp " . number_format($dendaTelat, 0, ',', '.') . "\n" .
                    "Denda Kerusakan: Rp " . number_format($dendaKerusakan, 0, ',', '.') . "\n" .
                    "Total Pembayaran: Rp " . number_format($totalPembayaran, 0, ',', '.') . "\n\n" .
                    "Invoice PDF:\n{$linkInvoice}\n\n" .
                    "CV Bio Mitra Mandiri";

                $this->kirimWhatsapp($nomor, $pesan);
            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | JIKA STATUS BELUM SELESAI
            |--------------------------------------------------------------------------
            | Tidak kirim PPN dan total pembayaran.
            */
            if ($data->user && $data->user->no_hp) {
                $nomor = $this->formatNomorWhatsapp($data->user->no_hp);

                $pesan =
                    "Halo {$data->user->name}, status peminjaman alat \"" .
                    ($data->alat->nama_alat ?? '-') .
                    "\" sekarang: {$data->status}.\n\n" .
                    "CV Bio Mitra Mandiri";

                $this->kirimWhatsapp($nomor, $pesan);
            }
        }

        return back()->with(
            'success',
            'Status berhasil diupdate, bukti tersimpan, dan notifikasi WhatsApp dikirim.'
        );
    }

    public function riwayat()
    {
        $data = Peminjaman::with(['user', 'alat', 'denda'])
            ->whereIn('status', [
                'selesai',
                'dikonfirmasi_mekanik',
                'menunggu_update_selesai',
                'bermasalah'
            ])
            ->latest()
            ->get();

        return view('mekanik.riwayat', compact('data'));
    }

    public function pengembalian()
    {
        $pengembalians = Peminjaman::with(['user', 'alat'])
            ->where('status', 'menunggu_konfirmasi_mekanik')
            ->latest()
            ->get();

        return view('mekanik.pengembalian', compact('pengembalians'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat', 'denda'])->findOrFail($id);

        if ($peminjaman->status != 'menunggu_konfirmasi_mekanik') {
            return back()->with(
                'error',
                'Data pengembalian ini sudah diproses atau status tidak sesuai.'
            );
        }

        $request->validate([
            'kondisi'   => 'required',
            'denda'     => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ], [
            'kondisi.required' => 'Kondisi alat wajib dipilih.',

            'denda.numeric'    => 'Denda harus berupa angka.',
            'denda.min'        => 'Denda tidak boleh kurang dari 0.',

            'foto.required'    => 'Foto bukti pengecekan wajib diupload.',
            'foto.image'       => 'File bukti harus berupa gambar.',
            'foto.mimes'       => 'Foto bukti harus berformat JPG, JPEG, atau PNG.',
            'foto.max'         => 'Ukuran foto bukti maksimal 10MB.',
        ]);

        $fileFoto = $request->file('foto');
        $fotoBinary = file_get_contents($fileFoto->getRealPath());
        $fotoMime = $fileFoto->getMimeType();

        $tglKembali = Carbon::parse($peminjaman->tgl_kembali);

        $hariTelat = 0;
        $dendaTelat = 0;

        if (now()->gt($tglKembali)) {
            $hariTelat = $tglKembali->diffInDays(now());
            $dendaTelat = $hariTelat * 50000;
        }

        $dendaKerusakan = 0;
        $kerusakan = 'Tidak ada kerusakan';

        /*
        |--------------------------------------------------------------------------
        | JIKA KONDISI TIDAK BAIK, BUAT DATA DENDA
        |--------------------------------------------------------------------------
        */
        if ($request->kondisi != 'baik') {

            $dendaKerusakan = $request->denda ?? 0;
            $kerusakan = $request->deskripsi ?? $request->kondisi;

            Denda::updateOrCreate(
            [
                'peminjaman_id' => $peminjaman->id,
            ],
            [
                'mekanik_id'         => auth()->id(),
                'kondisi'            => $request->kondisi,
                'deskripsi'          => $request->deskripsi,
                'nominal_mekanik'    => $dendaKerusakan,
                'nominal'            => $dendaKerusakan,
                'foto'               => $fotoBinary,
                'foto_mime'          => $fotoMime,
                'status_validasi'    => 'pending',
            ]
        );

        } else {

            Denda::where('peminjaman_id', $peminjaman->id)->delete();
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN HASIL PEMERIKSAAN
        |--------------------------------------------------------------------------
        | PPN dan total pembayaran belum dihitung di sini.
        */
        $peminjaman->hari_telat = $hariTelat;
        $peminjaman->denda_telat = $dendaTelat;
        $peminjaman->foto_pengecekan = $fotoBinary;
        $peminjaman->foto_pengecekan_mime = $fotoMime;
        $peminjaman->status = 'menunggu_update_selesai';
        $peminjaman->save();

        /*
        |--------------------------------------------------------------------------
        | KIRIM WHATSAPP HASIL PEMERIKSAAN
        |--------------------------------------------------------------------------
        | Tanpa PPN dan tanpa total pembayaran.
        */
        if ($peminjaman->user && $peminjaman->user->no_hp) {

            $nomor = $this->formatNomorWhatsapp($peminjaman->user->no_hp);

            $pesan =
                "Halo {$peminjaman->user->name}, hasil pemeriksaan pengembalian alat telah selesai.\n\n" .
                "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                "Kondisi: {$request->kondisi}\n" .
                "Kerusakan: {$kerusakan}\n" .
                "Terlambat: {$hariTelat} hari\n" .
                "Denda Telat: Rp " . number_format($dendaTelat, 0, ',', '.') . "\n" .
                "Denda Kerusakan: Rp " . number_format($dendaKerusakan, 0, ',', '.') . "\n\n" .
                "Data pengembalian sedang menunggu konfirmasi selesai.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with(
            'success',
            'Pemeriksaan selesai, bukti tersimpan, dan notifikasi WhatsApp dikirim ke user.'
        );
    }

    public function konfirmasiKembali($id)
    {
        $data = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        $data->status = 'dikonfirmasi_mekanik';
        $data->save();

        if ($data->user && $data->user->no_hp) {

            $nomor = $this->formatNomorWhatsapp($data->user->no_hp);

            $pesan =
                "Halo {$data->user->name}, pengembalian alat \"" .
                ($data->alat->nama_alat ?? '-') .
                "\" telah dikonfirmasi oleh mekanik.\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with(
            'success',
            'Pengembalian dikonfirmasi dan notifikasi WhatsApp dikirim.'
        );
    }

    public function dataPeminjaman()
    {
        $data = Peminjaman::with(['user', 'alat', 'denda'])
            ->latest()
            ->get();

        return view('mekanik.peminjaman', compact('data'));
    }

    public function alatRusak()
    {
        if (auth()->user()->role != 'mekanik') {
            abort(403);
        }

        $data = Denda::with([
                'pengajuan.user',
                'pengajuan.alat',
                'mekanik'
            ])
            ->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])
            ->latest()
            ->get();

        return view('mekanik.alat-rusak', compact('data'));
    }

    public function updateAlatRusak(Request $request, $id)
    {
        if (auth()->user()->role != 'mekanik') {
            abort(403);
        }

        $request->validate([
            'status_perbaikan' => 'required|in:rusak,perbaikan,selesai',
        ], [
            'status_perbaikan.required' => 'Status perbaikan wajib dipilih.',
            'status_perbaikan.in'       => 'Status perbaikan tidak valid.',
        ]);

        $denda = Denda::with([
                'pengajuan.user',
                'pengajuan.alat',
                'mekanik'
            ])
            ->findOrFail($id);

        $statusSebelumnya = $denda->status_validasi;

        $denda->update([
            'status_validasi' => $request->status_perbaikan,
        ]);

        /*
        |--------------------------------------------------------------------------
        | JIKA PERBAIKAN SELESAI, STOK ALAT DIKEMBALIKAN
        |--------------------------------------------------------------------------
        | Dicegah agar stok tidak bertambah berkali-kali jika status sudah selesai.
        */
        if ($request->status_perbaikan == 'selesai' && $statusSebelumnya != 'selesai') {

            $alat = $denda->pengajuan->alat ?? null;

            if ($alat) {
                $alat->increment('stok');
            }
        }

        return redirect()
            ->route('mekanik.alat-rusak')
            ->with('success', 'Status alat rusak berhasil diperbarui.');
    }

    public function ajukanHapusDenda($id)
    {
        if (auth()->user()->role != 'mekanik') {
            abort(403);
        }

        $denda = Denda::findOrFail($id);

        $denda->update([
            'status_hapus' => 'diajukan',
            'diajukan_hapus_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Permintaan hapus data denda dikirim, menunggu konfirmasi admin.');
    }

    private function formatNomorWhatsapp($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (substr($nomor, 0, 1) == '0') {
            $nomor = '62' . substr($nomor, 1);
        }

        return $nomor;
    }

    private function kirimWhatsapp($nomor, $pesan, $fileUrl = null)
    {
        $payload = [
            'target'      => $nomor,
            'message'     => $pesan,
            'countryCode' => '62',
        ];

        if ($fileUrl) {
            $payload['url'] = $fileUrl;
            $payload['filename'] = basename($fileUrl);
        }

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post('https://api.fonnte.com/send', $payload);
    }
}