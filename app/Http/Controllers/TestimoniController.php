<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimoni;

class TestimoniController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'pesan' => 'required'
        ]);

        $cek = Testimoni::where(
            'user_id',
            auth()->id()
        )->first();

        if($cek){
            return back()->with(
                'error',
                'Anda sudah memberikan testimoni'
            );
        }

        Testimoni::create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'pesan' => $request->pesan
        ]);

        return back()->with(
            'success',
            'Testimoni berhasil dikirim'
        );
    }
}