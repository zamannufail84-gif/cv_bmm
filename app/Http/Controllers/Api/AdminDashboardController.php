<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAlat = Alat::count();
        $totalUser = User::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('status', '!=', 'selesai')->count();

        $aktivitasTerbaru = Peminjaman::query()
            ->select('id_peminjaman', 'alat_id', 'user_id', 'tgl_pinjam', 'tgl_kembali', 'status', 'status_perpanjangan', 'created_at')
            ->with([
                'alat:id_alat,nama_alat',
                'user:id_users,name',
            ])
            ->latest('created_at')
            ->limit(10)
            ->get();

        return response()->json([
            'total_alat' => $totalAlat,
            'total_user' => $totalUser,
            'total_peminjaman' => $totalPeminjaman,
            'peminjaman_aktif' => $peminjamanAktif,
            'aktivitas_terbaru' => $aktivitasTerbaru,
        ]);
    }
}