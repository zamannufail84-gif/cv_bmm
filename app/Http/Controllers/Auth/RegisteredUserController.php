<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20'
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],
        ]);

        // FORMAT NOMOR WHATSAPP
        $noHp = preg_replace('/[^0-9]/', '', $request->no_hp);

        if (substr($noHp, 0, 1) == '0') {
            $noHp = '62' . substr($noHp, 1);
        }

        // GENERATE OTP 6 ANGKA
        $otp = random_int(100000, 999999);

        // SIMPAN USER
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $noHp,
            'password' => Hash::make($request->password),
            'otp_code' => $otp,
            'otp_expired_at' => Carbon::now()->addMinutes(5),
            'is_verified' => false,
        ]);

        // KIRIM OTP KE WHATSAPP
        Http::withHeaders([
            'Authorization' => 'CsuPFymPWgPvRvbBZr1J'
        ])->post('https://api.fonnte.com/send', [
            'target' => $noHp,
            'message' => 'Kode OTP CV BMM Anda adalah: '.$otp,
            'countryCode' => '62',
        ]);

        event(new Registered($user));

        return redirect('/verifikasi/'.$user->id);
    }

    public function verifikasiOtp(Request $request, $id)
    {
        $request->validate([
            'otp' => ['required', 'numeric']
        ]);

        $user = User::findOrFail($id);

        if (trim($user->otp_code) !== trim($request->otp)) {
            return back()->with(
                'error',
                'Kode OTP salah'
            );
        }

        if (now()->gt($user->otp_expired_at)) {
            return back()->with(
                'error',
                'Kode OTP sudah expired'
            );
        }

        $user->is_verified = true;
        $user->otp_code = null;
        $user->otp_expired_at = null;
        $user->save();

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function resendOtp($id)
    {
        $user = User::findOrFail($id);

        $otp = random_int(100000, 999999);

        $user->otp_code = $otp;
        $user->otp_expired_at = Carbon::now()->addMinutes(5);
        $user->save();

        Http::withHeaders([
            'Authorization' => 'CsuPFymPWgPvRvbBZr1J'
        ])->post('https://api.fonnte.com/send', [
            'target' => $user->no_hp,
            'message' => 'Kode OTP baru CV BMM Anda adalah: '.$otp,
            'countryCode' => '62',
        ]);

        return back()->with(
            'success',
            'Kode OTP baru sudah dikirim ke WhatsApp'
        );
    }
}