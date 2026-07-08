<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AuthController extends Controller
{
    // ===================== REGISTER FORM =====================
    public function registerForm()
    {
        if (Session::has('user')) {
            $user = Session::get('user');
            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/user/dashboard');
        }
        return view('auth.register');
    }

    // ===================== REGISTER =====================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim_nip' => 'nullable|string|max:20',
            'nama' => 'required|string|min:3|max:60',
            'nomor_hp' => 'required|string|min:10|max:13',
            'password' => 'required|string|min:4|max:8',
            'password_confirmation' => 'required|same:password'
        ], [
            'nim_nip.max' => 'NIM atau NIP maksimal 20 karakter.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 karakter.',
            'nama.max' => 'Nama lengkap maksimal 60 karakter.',
            'nomor_hp.required' => 'Nomor handphone wajib diisi.',
            'nomor_hp.min' => 'Nomor handphone minimal 10 digit.',
            'nomor_hp.max' => 'Nomor handphone maksimal 13 digit.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 4 karakter.',
            'password.max' => 'Password maksimal 8 karakter.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password tidak sesuai dengan password yang dimasukkan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tipe_user = 'umum';
        $existing_user_id = null;

        if ($request->nim_nip) {
            $mahasiswa = DB::table('profile_mahasiswa')->where('nim', $request->nim_nip)->first();
            if ($mahasiswa) {
                $tipe_user = 'mahasiswa';
                $existing_user_id = $mahasiswa->user_id;
            }

            if (!$mahasiswa) {
                $akademik = DB::table('profile_akademik')->where('nip', $request->nim_nip)->first();
                if ($akademik) {
                    $tipe_user = 'akademik';
                    $existing_user_id = $akademik->user_id;
                }
            }

            if (!$mahasiswa && !isset($akademik)) {
                $satpam = DB::table('profile_satpam')->where('id_satpam', $request->nim_nip)->first();
                if ($satpam) {
                    $tipe_user = 'satpam';
                    $existing_user_id = $satpam->user_id;
                }
            }
        }

        $existingUser = DB::table('users')->where('nomor_hp', $request->nomor_hp)->first();
        
        if ($existingUser) {
            $user_id = $existingUser->user_id;
            
            DB::table('users')->where('user_id', $user_id)->update([
                'nama' => $request->nama,
                'password' => $request->password,
                'nim_nip' => $request->nim_nip,
                'tipe_user' => $tipe_user,
                'status' => 'active',
                'updated_at' => now()
            ]);

            if ($existing_user_id) {
                if ($tipe_user == 'mahasiswa') {
                    DB::table('profile_mahasiswa')->where('user_id', $existing_user_id)
                        ->update(['user_id' => $user_id]);
                } elseif ($tipe_user == 'akademik') {
                    DB::table('profile_akademik')->where('user_id', $existing_user_id)
                        ->update(['user_id' => $user_id]);
                } elseif ($tipe_user == 'satpam') {
                    DB::table('profile_satpam')->where('user_id', $existing_user_id)
                        ->update(['user_id' => $user_id]);
                }
            }

            $this->createNotifikasi(
                $user_id,
                'Akun Diperbarui',
                'Akun Anda telah diperbarui dengan data baru. Silakan login.',
                '/login'
            );

            return redirect('/login')->with('success', 'Akun berhasil diperbarui. Silakan login.');
        }

        $user_id = DB::table('users')->insertGetId([
            'nama' => $request->nama,
            'nomor_hp' => $request->nomor_hp,
            'password' => $request->password,
            'role' => 'user',
            'status' => 'active',
            'tipe_user' => $tipe_user,
            'nim_nip' => $request->nim_nip,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($existing_user_id) {
            if ($tipe_user == 'mahasiswa') {
                DB::table('profile_mahasiswa')->where('user_id', $existing_user_id)
                    ->update(['user_id' => $user_id]);
            } elseif ($tipe_user == 'akademik') {
                DB::table('profile_akademik')->where('user_id', $existing_user_id)
                    ->update(['user_id' => $user_id]);
            } elseif ($tipe_user == 'satpam') {
                DB::table('profile_satpam')->where('user_id', $existing_user_id)
                    ->update(['user_id' => $user_id]);
            }
        }

        return redirect('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    // ===================== AKTIVASI AKUN =====================
    public function aktivasiAkun(Request $request)
    {
        return $this->register($request);
    }

    // ===================== LOGIN FORM =====================
    public function loginForm()
    {
        if (Session::has('user')) {
            $user = Session::get('user');
            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/user/dashboard');
        }
        
        if (request()->has('redirect_to')) {
            $redirectUrl = base64_decode(request()->redirect_to);
            if ($redirectUrl && str_contains($redirectUrl, url('/'))) {
                Session::put('redirect_after_login', $redirectUrl);
            }
        }
        
        return view('auth.login');
    }

    // ===================== LOGIN =====================
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string',
            'password' => 'required|string|max:8'
        ], [
            'login.required' => 'Nama atau nomor handphone wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.max' => 'Password maksimal 8 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = DB::table('users')
            ->where('nama', $request->login)
            ->orWhere('nomor_hp', $request->login)
            ->first();

        if (!$user) {
            return back()->with('error', 'Nama atau Nomor Handphone tidak ditemukan.');
        }

        // ✅ PRIORITASKAN PLAIN TEXT
        if ($user->password === $request->password) {
            Session::put('user', $user);
            return $this->redirectAfterLogin($user, $request);
        }

        // ✅ FALLBACK: CEK HASH (JIKA MASIH ADA)
        try {
            if (Hash::check($request->password, $user->password)) {
                // Update ke plain text
                DB::table('users')
                    ->where('user_id', $user->user_id)
                    ->update([
                        'password' => $request->password,
                        'updated_at' => now()
                    ]);

                $user = DB::table('users')
                    ->where('user_id', $user->user_id)
                    ->first();

                Session::put('user', $user);
                return $this->redirectAfterLogin($user, $request);
            }
        } catch (\Exception $e) {
            // Abaikan
        }

        return back()->with('error', 'Password yang Anda masukkan salah.');
    }

    private function redirectAfterLogin($user, $request)
    {
        if ($user->status !== 'active') {
            return back()->with('error', 'Akun Anda belum aktif. Silakan hubungi admin.');
        }

        if ($request->has('redirect_to')) {
            $redirectUrl = base64_decode($request->redirect_to);
            if ($redirectUrl && str_contains($redirectUrl, url('/'))) {
                Session::forget('redirect_after_login');
                return redirect($redirectUrl)->with('success', 'Selamat datang! Silakan lanjutkan.');
            }
        }
        
        if (Session::has('redirect_after_login')) {
            $redirectUrl = Session::get('redirect_after_login');
            Session::forget('redirect_after_login');
            if ($redirectUrl && str_contains($redirectUrl, url('/'))) {
                return redirect($redirectUrl)->with('success', 'Selamat datang! Silakan lanjutkan.');
            }
        }

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Selamat datang Admin');
        }

        return redirect('/user/dashboard')->with('success', 'Selamat datang');
    }

    // ===================== LOGOUT =====================
    public function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }

    // ===================== RESET PASSWORD =====================
    public function resetPasswordForm()
    {
        if (Session::has('user')) {
            $user = Session::get('user');
            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/user/dashboard');
        }
        return view('auth.reset_password');
    }

    public function verifikasiReset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|min:3|max:60',
            'nomor_hp' => 'nullable|string|min:10|max:13',
            'nim_nip' => 'nullable|string|max:20',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 3 karakter.',
            'nama.max' => 'Nama lengkap maksimal 60 karakter.',
            'nomor_hp.min' => 'Nomor handphone minimal 10 digit.',
            'nomor_hp.max' => 'Nomor handphone maksimal 13 digit.',
            'nim_nip.max' => 'NIM atau NIP maksimal 20 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = null;

        if ($request->nomor_hp) {
            $user = DB::table('users')
                ->where('nama', $request->nama)
                ->where('nomor_hp', $request->nomor_hp)
                ->first();
        }

        if (!$user && $request->nim_nip) {
            $user = DB::table('users')
                ->where('nama', $request->nama)
                ->where('nim_nip', $request->nim_nip)
                ->first();
        }

        if (!$user) {
            $query = DB::table('users')->where('nama', $request->nama);

            if ($request->nomor_hp) {
                $query->where('nomor_hp', $request->nomor_hp);
            }

            if ($request->nim_nip) {
                $query->where('nim_nip', $request->nim_nip);
            }

            $user = $query->first();
        }

        if (!$user) {
            return back()->with('error', 'Data tidak ditemukan. Pastikan nama dan salah satu data (NIM/NIP atau Nomor HP) sesuai.')->withInput();
        }

        Session::put('reset_user_id', $user->user_id);
        Session::put('reset_nama', $user->nama);

        return redirect()->route('reset.password.baru')->with('success', 'Verifikasi berhasil. Silakan buat password baru.');
    }

    public function resetPasswordBaruForm()
    {
        if (Session::has('user')) {
            $user = Session::get('user');
            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/user/dashboard');
        }

        if (!Session::has('reset_user_id')) {
            return redirect()->route('reset.password.form')->with('error', 'Silakan verifikasi data Anda terlebih dahulu.');
        }

        return view('auth.reset_password_baru');
    }

    public function resetPasswordBaru(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password_baru' => 'required|string|min:4|max:8',
            'konfirmasi_password' => 'required|same:password_baru'
        ], [
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 4 karakter.',
            'password_baru.max' => 'Password baru maksimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi password wajib diisi.',
            'konfirmasi_password.same' => 'Konfirmasi password tidak sesuai dengan password yang dimasukkan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userId = Session::get('reset_user_id');
        if (!$userId) {
            return redirect()->route('reset.password.form')->with('error', 'Sesi verifikasi telah berakhir. Silakan ulangi proses reset password.');
        }

        DB::table('users')
            ->where('user_id', $userId)
            ->update([
                'password' => $request->password_baru,
                'updated_at' => now()
            ]);

        $this->createNotifikasi(
            $userId,
            'Password Berhasil Direset',
            'Password Anda telah berhasil diubah pada ' . now()->format('d M Y H:i') . '.',
            '/login'
        );

        Session::forget('reset_user_id');
        Session::forget('reset_nama');

        return redirect('/login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }

    public function cekNimNip(Request $request)
    {
        $nim_nip = $request->get('nim_nip');
        
        if (!$nim_nip) {
            return response()->json(['found' => false]);
        }

        $mahasiswa = DB::table('profile_mahasiswa')->where('nim', $nim_nip)->first();
        if ($mahasiswa) {
            $user = DB::table('users')->where('user_id', $mahasiswa->user_id)->first();
            return response()->json([
                'found' => true,
                'nama' => $user ? $user->nama : null,
                'tipe' => 'mahasiswa'
            ]);
        }

        $akademik = DB::table('profile_akademik')->where('nip', $nim_nip)->first();
        if ($akademik) {
            $user = DB::table('users')->where('user_id', $akademik->user_id)->first();
            return response()->json([
                'found' => true,
                'nama' => $user ? $user->nama : null,
                'tipe' => 'akademik'
            ]);
        }

        $satpam = DB::table('profile_satpam')->where('id_satpam', $nim_nip)->first();
        if ($satpam) {
            $user = DB::table('users')->where('user_id', $satpam->user_id)->first();
            return response()->json([
                'found' => true,
                'nama' => $user ? $user->nama : null,
                'tipe' => 'satpam'
            ]);
        }

        return response()->json(['found' => false]);
    }

    // ===================== NOTIFIKASI =====================
    private function createNotifikasi($userId, $judul, $pesan, $link = null)
    {
        $existing = DB::table('notifikasi')
            ->where('user_id', $userId)
            ->where('judul', $judul)
            ->where('created_at', '>', now()->subHour())
            ->first();
        
        if ($existing) {
            return;
        }

        DB::table('notifikasi')->insert([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'link' => $link,
            'is_dibaca' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}