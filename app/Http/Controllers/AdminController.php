<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $totalAlat = Alat::count();

        $totalUser = User::where('role', 'peminjam')->count();

        $totalPeminjaman = Peminjaman::count();

        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $latestPeminjaman = Peminjaman::with([
                'user',
                'alat'
            ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAlat',
            'totalUser',
            'totalPeminjaman',
            'dipinjam',
            'latestPeminjaman'
        ));
    }

    public function peminjamanAktif()
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $data = Peminjaman::with([
                'user',
                'alat',
                'denda'
            ])
            ->whereIn('status', [
                'diproses',
                'dipinjam',
                'menunggu_konfirmasi_mekanik',
                'menunggu_update_selesai',
                'dikonfirmasi_mekanik',
                'selesai'
            ])
            ->latest()
            ->get();

        return view(
            'admin.peminjaman-aktif.index',
            compact('data')
        );
    }

    public function alatRusak()
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $data = Denda::with([
                'peminjaman.user',
                'peminjaman.alat',
                'mekanik',
                'divalidasiOleh',
            ])
            ->whereIn('kondisi', [
                'rusak_ringan',
                'rusak_berat'
            ])
            ->whereIn('status_validasi', [
                'pending',
                'rusak',
                'perbaikan',
                'selesai'
            ])
            ->latest()
            ->get();

        return view('admin.alat-rusak', compact('data'));
    }
    public function gambarDenda($id)
    {
        $denda = \App\Models\Denda::findOrFail($id);

        if (!$denda->foto) {
            abort(404, 'Foto denda tidak tersedia');
        }

        return response($denda->foto)
            ->header('Content-Type', $denda->foto_mime ?? 'image/jpeg')
            ->header('Content-Disposition', 'inline');
    }

    public function aksiAlatRusak(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $denda = Denda::with(['peminjaman.user', 'peminjaman.alat'])->findOrFail($id);

        $request->validate([
            'aksi' => 'required|in:setuju,revisi',
            'nominal' => 'required_if:aksi,revisi|nullable|numeric|min:0',
        ], [
            'nominal.required_if' => 'Harga denda wajib diisi jika tidak setuju dengan harga mekanik.',
            'nominal.numeric'     => 'Harga denda harus berupa angka.',
            'nominal.min'         => 'Harga denda tidak boleh kurang dari 0.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | TENTUKAN NOMINAL FINAL
        |--------------------------------------------------------------------------
        | Setuju -> pakai usulan mekanik (nominal_mekanik).
        | Tidak setuju -> pakai nominal baru dari input admin.
        */
        $nominalFinal = $request->aksi == 'setuju'
            ? ($denda->nominal_mekanik ?? 0)
            : (int) $request->nominal;

        $denda->update([
            'nominal'          => $nominalFinal,
            'divalidasi_admin' => true,
            'divalidasi_oleh'  => auth()->id(),
            'divalidasi_at'    => now(),
        ]);

        $user = $denda->peminjaman->user ?? null;

        if ($user && $user->no_hp) {
            $nomor = $this->formatNomorWhatsapp($user->no_hp);

            $pesan =
                "Halo {$user->name}, harga denda kerusakan alat \"" .
                ($denda->peminjaman->alat->nama_alat ?? '-') .
                "\" telah divalidasi oleh admin.\n\n" .
                "Kerusakan: " . ($denda->deskripsi ?? '-') . "\n" .
                "Nominal Denda: Rp " . number_format($nominalFinal, 0, ',', '.') . "\n\n" .
                "CV Bio Mitra Mandiri";

            $this->kirimWhatsapp($nomor, $pesan);
        }

        $pesanSukses = $request->aksi == 'setuju'
            ? 'Harga denda dari mekanik disetujui dan notifikasi dikirim ke peminjam.'
            : 'Harga denda diubah oleh admin dan notifikasi dikirim ke peminjam.';

        return back()->with('success', $pesanSukses);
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

    // ================= KELOLA USER =================

    public function users()
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $users = User::latest()->get();

        return view('admin.user.index', compact('users'));
    }

    public function createUser()
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        return view('admin.user.create');
    }

    public function storeUser(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'role' => 'required|in:admin,mekanik,peminjam',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/admin/users')
            ->with('success', 'Data user berhasil ditambahkan');
    }

    public function editUser($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
            'role' => 'required|in:admin,mekanik,peminjam',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect('/admin/users')
            ->with('success', 'Data user berhasil diperbarui');
    }

    public function deleteUser($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return back()->with('error', 'Akun yang sedang login tidak dapat dihapus');
        }

        $user->delete();

        return back()->with('success', 'Data user berhasil dihapus');
    }
}