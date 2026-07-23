<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    // ================= USER =================
    public function produk()
    {
        $alat = Alat::all();
        return view('produk', compact('alat'));
    }

    // ================= ADMIN =================
    public function index()
    {
        $alat = Alat::all();
        return view('admin.kelola-alat.index', compact('alat'));
    }

    // ================= TAMBAH ALAT =================
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|max:150',
            'stok' => 'required|integer',
            'harga_sewa' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_alat.required' => 'Nama alat wajib diisi',
            'stok.required' => 'Stok wajib diisi',
            'stok.integer' => 'Stok harus angka',
            'harga_sewa.required' => 'Harga wajib diisi',
            'gambar.required' => 'Gambar wajib diupload',
        ]);

        $harga = str_replace('.', '', $request->harga_sewa);

        $file = $request->file('gambar');

        Alat::create([
            'nama_alat' => $request->nama_alat,
            'stok' => $request->stok,
            'harga_sewa' => $harga,
            'gambar' => file_get_contents($file->getRealPath()),
            'gambar_mime' => $file->getMimeType(),
            'deskripsi' => $request->deskripsi ?? '-',
        ]);

        return back()->with('success', 'Alat berhasil ditambahkan');
    }

    // ================= UPDATE ALAT =================
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama_alat' => 'required|max:150',
            'stok' => 'required',
            'harga_sewa' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // ðŸ”¥ CONVERT RUPIAH
        $harga = str_replace('.', '', $request->harga_sewa);

        // jika upload gambar baru, timpa data BLOB & mime lama
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $alat->gambar = file_get_contents($file->getRealPath());
            $alat->gambar_mime = $file->getMimeType();
        }

        // update data
        $alat->nama_alat = $request->nama_alat;
        $alat->deskripsi = $request->deskripsi ?? '-';
        $alat->stok = $request->stok;
        $alat->harga_sewa = $harga; // âœ… pakai hasil convert

        $alat->save();

        return back()->with('success', 'Alat berhasil diupdate');
    }

    // ================= HAPUS ALAT =================
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        $alat->delete();

        return back()->with('success', 'Alat berhasil dihapus');
    }

    // ================= TAMBAH STOK =================
    public function tambahStok(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $alat->increment('stok', $request->jumlah);

        return back()->with('success', 'Stok berhasil ditambah');
    }

    // ================= TAMPILKAN GAMBAR =================
    public function gambar($id)
    {
        $alat = Alat::findOrFail($id);

        if (!$alat->gambar) {
            abort(404);
        }

        return response($alat->gambar)
            ->header('Content-Type', $alat->gambar_mime);
    }
}
