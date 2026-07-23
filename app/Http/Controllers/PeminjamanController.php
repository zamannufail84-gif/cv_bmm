<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Support\Facades\Http;

class PeminjamanController extends Controller
{
    public function mekanik()
    {
        if (auth()->user()->role != 'mekanik') {
            abort(403);
        }

        $data = Peminjaman::with('user', 'alat')->latest()->get();

        $diproses = Peminjaman::where('status', 'diproses')->count();
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $selesai = Peminjaman::where('status', 'selesai')->count();

        $pengembalians = Peminjaman::with('user', 'alat')
            ->where('status', 'pengembalian_diajukan')
            ->get();

        return view(
            'mekanik.dashboard',
            compact(
                'data',
                'diproses',
                'dipinjam',
                'selesai',
                'pengembalians'
            )
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diproses,dipinjam,selesai',
            'harga'  => 'nullable'
        ]);

        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        $harga = preg_replace('/[^0-9]/', '', $request->harga ?? 0);
        $harga = $harga ? (int) $harga : 0;

        $peminjaman->update([
            'status' => $request->status,
            'harga'  => $harga
        ]);

        if ($peminjaman->user && $peminjaman->user->no_hp) {

            $nomor = $this->formatNomorWhatsapp($peminjaman->user->no_hp);

            if ($request->status == 'selesai') {

                $dendaKerusakan = Denda::where('peminjaman_id', $peminjaman->id)
                    ->sum('nominal');

                $dataDenda = Denda::where('peminjaman_id', $peminjaman->id)
                    ->latest()
                    ->first();

                $hasilPemeriksaan = $dataDenda->deskripsi ?? 'Tidak ada kerusakan';

               $dendaTelat = $peminjaman->denda_telat ?? 0;

                $ppn = $harga * 0.11;

                $totalPembayaran = $harga + $ppn + $dendaTelat + $dendaKerusakan;

                $peminjaman->update([
                    'ppn' => $ppn,
                    'total_pembayaran' => $totalPembayaran,
                ]);

                $pesan =
                    "Halo {$peminjaman->user->name}, hasil pemeriksaan pengembalian alat telah selesai.\n\n" .
                    "Nama Alat: " . ($peminjaman->alat->nama_alat ?? '-') . "\n" .
                    "Hasil Pemeriksaan: {$hasilPemeriksaan}\n" .
                    "Harga Sewa: Rp " . number_format($harga, 0, ',', '.') . "\n" .
                    "Harga Sewa: Rp " . number_format($harga, 0, ',', '.') . "\n" .
                    "PPN 11%: Rp " . number_format($ppn, 0, ',', '.') . "\n" .
                    "Denda Telat: Rp " . number_format($dendaTelat, 0, ',', '.') . "\n" . 
                    "Total Pembayaran: Rp " . number_format($totalPembayaran, 0, ',', '.') . "\n\n" .
                    "Silakan lakukan pembayaran sesuai total yang tertera.\n\n" .
                    "CV Bio Mitra Mandiri";

            } else {

                $pesan =
                    "Halo {$peminjaman->user->name}, status peminjaman alat \"" .
                    ($peminjaman->alat->nama_alat ?? '-') .
                    "\" sekarang: {$peminjaman->status}.\n\n" .
                    "CV Bio Mitra Mandiri";
            }

            $this->kirimWhatsapp($nomor, $pesan);
        }

        return back()->with('success', 'Status & harga berhasil diupdate dan notifikasi WhatsApp dikirim');
    }

    public function konfirmasiPengembalian($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);

        $peminjaman->status = 'selesai';
        $peminjaman->save();

        return back()->with(
            'success',
            'Pengembalian dikonfirmasi'
        );
    }

    public function dataPeminjaman()
    {
        $data = Peminjaman::with('user', 'alat')->latest()->get();

        return view(
            'mekanik.peminjaman',
            compact('data')
        );
    }

    public function pengembalian()
    {
        $pengembalians = Peminjaman::with('user', 'alat')
            ->where('status', 'pengembalian_diajukan')
            ->get();

        return view(
            'mekanik.pengembalian',
            compact('pengembalians')
        );
    }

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
        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN')
        ])->post('https://api.fonnte.com/send', [
            'target' => $nomor,
            'message' => $pesan,
            'countryCode' => '62',
        ]);
    }
}
