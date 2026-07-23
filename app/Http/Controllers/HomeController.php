<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimoni;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 6 testimoni terbaru beserta data user
        $testimonis = Testimoni::with('user')
            ->latest()
            ->take(6)
            ->get();

        // Hitung rata-rata rating
        $avgRating = Testimoni::avg('rating');

        // Cek apakah user yang login sudah pernah memberikan testimoni
        $userTestimoni = null;

        if (auth()->check()) {
            $userTestimoni = Testimoni::where('user_id', auth()->id())->first();
        }

        return view('home', compact(
            'testimonis',
            'avgRating',
            'userTestimoni'
        ));
    }
}