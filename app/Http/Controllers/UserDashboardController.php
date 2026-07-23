<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Peminjaman;

class UserDashboardController extends Controller
{
    public function index()
    {
        // ambil id user login
        $userId = auth()->id();

        // data pengajuan user
        $pengajuan = Pengajuan::with('alat')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        // data riwayat peminjaman
        $riwayat = Peminjaman::with('alat')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('user.dashboard', compact('pengajuan', 'riwayat'));
    }
}