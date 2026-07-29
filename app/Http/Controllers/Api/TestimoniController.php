<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    // Daftar testimoni terbaru (untuk ditampilkan di app)
    public function index()
    {
        $testimonis = Testimoni::with('user:id_users,name')
            ->latest()
            ->take(20)
            ->get()
            ->map(fn ($t) => [
                'id_testimoni' => $t->id_testimoni,
                'rating' => $t->rating,
                'komentar' => $t->pesan,        // <-- mapping pesan -> komentar
                'created_at' => $t->created_at,
                'user' => $t->user ? ['name' => $t->user->name] : null,
            ]);

        return response()->json($testimonis);
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',    // <-- terima komentar
        ]);

        $sudahAda = Testimoni::where('user_id', $request->user()->id)->first();

        if ($sudahAda) {
            return response()->json(['message' => 'Anda sudah memberikan testimoni'], 422);
        }

        Testimoni::create([
            'user_id' => $request->user()->id,
            'rating' => $request->rating,
            'pesan' => $request->komentar,      // <-- simpan ke kolom pesan
        ]);

        return response()->json(['message' => 'Testimoni berhasil dikirim'], 201);
    }
}