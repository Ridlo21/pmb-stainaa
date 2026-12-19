<?php

namespace App\Http\Controllers;

use App\Models\PmbApprove;
use App\Models\PmbUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PmbAuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('pmb.dashboard');
        }
        return view('pmb.auth.register');
    }

    public function register(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:tb_pmb_user,email',
                'password' => 'required|string|min:6|confirmed',
            ], [
                'nama.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                $firstError = collect($e->errors())->flatten()->first();
                return response()->json([
                    'status' => 'error',
                    'message' => $firstError ?? 'Data yang dimasukkan tidak valid.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        try {
            // Generate unique 12-digit numeric token
            do {
                $token = (string) mt_rand(100000000000, 999999999999);
            } while (PmbUser::where('token', $token)->exists());

            // Create PMB user
            $user = PmbUser::create([
                'token' => $token,
                'nama' => strtoupper(trim($request->nama)),
                'email' => strtolower(trim($request->email)),
                'password' => password_hash($request->password, PASSWORD_BCRYPT),
                'role' => 'user',
                'verifikasi_kode' => '',
                'status' => 'aktif',
            ]);

            // Initialize PMB approve tracking
            PmbApprove::create([
                'token' => $token,
                'status_formulir' => 'belum',
                'status_pembayaran' => 'belum',
                'status_seleksi' => 'belum',
                'tanggal_approve' => '',
                'status' => 'tidak',
            ]);

            Auth::login($user);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Pendaftaran akun berhasil! Selamat datang di Portal PMB STAINAA.',
                    'redirect' => route('pmb.dashboard')
                ]);
            }

            return redirect()->route('pmb.dashboard')->with('success', 'Pendaftaran akun berhasil! Selamat datang di Portal PMB STAINAA.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan sistem saat memproses pendaftaran. Silakan coba lagi.'
                ], 500);
            }
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('pmb.dashboard');
        }
        return view('pmb.auth.login');
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ], [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                $firstError = collect($e->errors())->flatten()->first();
                return response()->json([
                    'status' => 'error',
                    'message' => $firstError ?? 'Data yang dimasukkan tidak valid.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        try {
            $user = PmbUser::where('email', strtolower(trim($request->email)))->first();

            if ($user && password_verify($request->password, $user->password)) {
                if ($user->status !== 'aktif' && !empty($user->status)) {
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Akun Anda tidak aktif. Silakan hubungi panitia PMB.'
                        ], 403);
                    }
                    return back()->withInput()->withErrors(['email' => 'Akun Anda tidak aktif. Silakan hubungi panitia PMB.']);
                }

                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                $redirectUrl = session()->pull('url.intended', route('pmb.dashboard'));

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Login berhasil! Selamat datang kembali, ' . $user->nama . '.',
                        'redirect' => $redirectUrl
                    ]);
                }

                return redirect()->intended(route('pmb.dashboard'))->with('success', 'Selamat datang kembali, ' . $user->nama . '!');
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email atau kata sandi yang Anda masukkan salah.'
                ], 401);
            }

            return back()->withInput()->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan sistem saat memproses login. Silakan coba lagi.'
                ], 500);
            }
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pmb.login')->with('success', 'Anda telah berhasil keluar (logout).');
    }
}
