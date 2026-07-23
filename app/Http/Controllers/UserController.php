<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function profil()
    {
        return view('user.profil');
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'no_hp' => 'nullable|string|max:20',
            'password' => 'nullable|min:6',
        ]);

        $user = Auth::user();

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        // Jika nomor HP tidak berubah
        if ($request->no_hp == $user->no_hp) {
            $user->save();

            return redirect('/user/profil')
                ->with('success', 'Profil berhasil diperbarui');
        }

        // Jika nomor HP berubah, kirim OTP ke nomor baru
        $otp = rand(100000, 999999);

        $user->otp_code = $otp;
        $user->otp_expired_at = now()->addMinutes(5);
        $user->is_verified = false;
        $user->save();

        // Simpan nomor baru sementara di session
        session([
            'no_hp_baru' => $request->no_hp
        ]);

        $this->kirimOtpWhatsapp($request->no_hp, $otp);

        return redirect('/user/profil/verifikasi-otp')
            ->with('success', 'Kode OTP telah dikirim ke nomor HP baru Anda');
    }

    public function formOtp()
    {
        return view('user.verifikasi-otp');
    }

    public function verifikasiOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required',
        ]);

        $user = Auth::user();

        if (!$user->otp_code || !session('no_hp_baru')) {
            return redirect('/user/profil')
                ->with('error', 'Tidak ada proses perubahan nomor HP');
        }

        if (now()->greaterThan($user->otp_expired_at)) {
            return redirect('/user/profil/verifikasi-otp')
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan update nomor HP kembali.');
        }

        if ($request->otp_code != $user->otp_code) {
            return redirect('/user/profil/verifikasi-otp')
                ->with('error', 'Kode OTP salah');
        }

        // OTP benar, nomor HP baru disimpan
        $user->no_hp = session('no_hp_baru');
        $user->otp_code = null;
        $user->otp_expired_at = null;
        $user->is_verified = true;
        $user->save();

        session()->forget('no_hp_baru');

        return redirect('/user/profil')
            ->with('success', 'Nomor HP berhasil diperbarui');
    }

    private function kirimOtpWhatsapp($noHp, $otp)
    {
        $pesan = "Halo " . Auth::user()->name . ", kode OTP untuk mengganti nomor HP Anda adalah: " . $otp . ". Kode ini berlaku selama 5 menit.\n\nCV Bio Mitra Mandiri";

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/send', [
            'target' => $noHp,
            'message' => $pesan,
        ]);
    }
}