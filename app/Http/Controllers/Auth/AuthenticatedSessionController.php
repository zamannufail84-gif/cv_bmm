<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = auth()->user();

        if ($user->role == 'admin') {
            return redirect('/admin');
        }

        if ($user->role == 'mekanik') {
            return redirect('/mekanik');
        }

        return redirect('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                Auth::login($user);

                if (empty($user->no_hp)) {
                    return redirect('/lengkapi-nomor-hp');
                }

                return redirect('/');
            }

            session([
                'google_name' => $googleUser->getName(),
                'google_email' => $googleUser->getEmail(),
            ]);

            return redirect('/lengkapi-nomor-hp');

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login Google gagal.');
        }
    }

    public function formNomorHp()
    {
        if (!Auth::check() && !session('google_email')) {
            return redirect('/login');
        }

        return view('auth.lengkapi-no-hp');
    }

    public function kirimOtpWa(Request $request)
    {
        $request->validate([
            'no_hp' => 'required|string|max:20',
        ]);

        $no_hp = preg_replace('/[^0-9]/', '', $request->no_hp);

        if (substr($no_hp, 0, 1) === '0') {
            $no_hp = '62' . substr($no_hp, 1);
        }

        if (substr($no_hp, 0, 2) !== '62') {
            $no_hp = '62' . $no_hp;
        }

        $otp = rand(100000, 999999);

        session([
            'otp_no_hp' => $no_hp,
            'otp_kode' => $otp,
            'otp_expired' => now()->addMinutes(5),
        ]);

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/send', [
            'target' => $no_hp,
            'message' => "Kode OTP CV Bio Mitra Mandiri Anda adalah: $otp. Jangan bagikan kode ini kepada siapa pun.",
        ]);

        return redirect()
            ->route('form.verifikasi.otp', ['id' => 1])
            ->with('success', 'Kode OTP berhasil dikirim ke WhatsApp.');
    }

    public function formVerifikasiOtp($id)
    {
        if (!session('otp_no_hp') || !session('otp_kode')) {
            return redirect('/lengkapi-nomor-hp')
                ->with('error', 'Silakan masukkan nomor WhatsApp terlebih dahulu.');
        }

        return view('auth.verifikasi', compact('id'));
    }

    public function verifikasiOtp(Request $request, $id)
    {
        $request->validate([
            'otp' => 'required|string|max:6',
        ]);

        if (!session('otp_kode') || !session('otp_no_hp')) {
            return redirect('/lengkapi-nomor-hp')
                ->with('error', 'Kode OTP tidak ditemukan. Silakan kirim ulang OTP.');
        }

        if (now()->greaterThan(session('otp_expired'))) {
            return back()->with('error', 'Kode OTP sudah expired. Silakan kirim ulang OTP.');
        }

        if ($request->otp != session('otp_kode')) {
            return back()->with('error', 'Kode OTP salah.');
        }

        $no_hp = session('otp_no_hp');

        if (Auth::check()) {
            $user = Auth::user();
            $user->no_hp = $no_hp;
            $user->save();
        } else {
            $user = User::create([
                'name' => session('google_name'),
                'email' => session('google_email'),
                'no_hp' => $no_hp,
                'password' => bcrypt('12345678'),
                'role' => 'peminjam',
            ]);

            Auth::login($user);
        }

        session()->forget([
            'google_name',
            'google_email',
            'otp_no_hp',
            'otp_kode',
            'otp_expired',
        ]);

        return redirect('/')->with('success', 'Nomor WhatsApp berhasil diverifikasi.');
    }

    public function resendOtp($id)
    {
        if (!session('otp_no_hp')) {
            return redirect('/lengkapi-nomor-hp')
                ->with('error', 'Nomor WhatsApp tidak ditemukan. Silakan isi ulang nomor.');
        }

        $otp = rand(100000, 999999);

        session([
            'otp_kode' => $otp,
            'otp_expired' => now()->addMinutes(5),
        ]);

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/send', [
            'target' => session('otp_no_hp'),
            'message' => "Kode OTP baru CV Bio Mitra Mandiri Anda adalah: $otp. Jangan bagikan kode ini kepada siapa pun.",
        ]);

        return back()->with('success', 'Kode OTP baru berhasil dikirim.');
    }
}