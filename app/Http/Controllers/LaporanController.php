<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with([
                'user',
                'alat',
                'denda'
            ])
            ->whereIn('status', [
                'selesai',
                'diperiksa',
                'bermasalah',
                'dikembalikan',
                'dikonfirmasi_mekanik',
                'menunggu_update_selesai'
            ]);

        if ($request->bulan) {
            $query->whereMonth('tgl_pinjam', $request->bulan);
        }

        if ($request->tahun) {
            $query->whereYear('tgl_pinjam', $request->tahun);
        }

        $laporan = $query
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('laporan.index', compact('laporan'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'penanggung_jawab' => 'required|string|max:100',
        ], [
            'penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi sebelum export laporan.',
        ]);

        return Excel::download(
            new LaporanExport($request),
            'laporan-peminjaman.xlsx'
        );
    }

    public function exportPdf(Request $request)
{
    $request->validate([
        'penanggung_jawab' => 'required|string|max:100',
    ], [
        'penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi sebelum export laporan.',
    ]);

    $query = Peminjaman::with(['user', 'alat', 'denda'])
        ->whereIn('status', [
            'selesai',
            'diperiksa',
            'bermasalah',
            'dikembalikan',
            'dikonfirmasi_mekanik',
            'menunggu_update_selesai'
        ]);

    if ($request->bulan) {
        $query->whereMonth('tgl_pinjam', $request->bulan);
    }

    if ($request->tahun) {
        $query->whereYear('tgl_pinjam', $request->tahun);
    }

    $laporan = $query->orderBy('tgl_pinjam', 'asc')->get();

    $bulan = $request->bulan;
    $tahun = $request->tahun;
    $tanggalCetak = now()->format('d/m/Y');
    $penanggungJawab = $request->penanggung_jawab ?: '(...........................)';

    $pdf = Pdf::loadView('laporan.pdf', compact(
        'laporan',
        'bulan',
        'tahun',
        'tanggalCetak',
        'penanggungJawab'
    ))->setPaper('a4', 'landscape');

    $namaFile = 'laporan-peminjaman-' . now()->format('Ymd-His') . '.pdf';

    return $pdf->download($namaFile);
}
    public function alatRusak(Request $request)
    {
        $query = Denda::with(['peminjaman.user', 'peminjaman.alat', 'mekanik'])
            ->whereIn('kondisi', ['rusak_ringan', 'rusak_berat']);

        if ($request->bulan && $request->tahun) {
            $query->whereMonth('created_at', $request->bulan)
                  ->whereYear('created_at', $request->tahun);
            $periode = date('F', mktime(0, 0, 0, $request->bulan, 1)) . ' ' . $request->tahun;
        } elseif ($request->tahun) {
            $query->whereYear('created_at', $request->tahun);
            $periode = 'Tahun ' . $request->tahun;
        } else {
            // Default: 1 bulan terakhir dari hari ini
            $query->where('created_at', '>=', now()->subMonth());
            $periode = '1 Bulan Terakhir (' . now()->subMonth()->format('d/m/Y') . ' - ' . now()->format('d/m/Y') . ')';
        }

        $data = $query->latest()->get();

        return view('laporan.alat-rusak', compact('data', 'periode'));
    }
}