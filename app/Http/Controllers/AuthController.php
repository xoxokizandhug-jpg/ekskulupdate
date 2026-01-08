<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = DB::table('user')->where('username', $request->username)->first();
        if (!$user) {
            return back()->withErrors(['username' => 'Username tidak ditemukan.'])->onlyInput('username');
        }

        $input = (string) $request->password;
        $dbPass = (string) $user->password;

        // Support: md5 (32 char) / plaintext
        $ok = false;
        if (strlen($dbPass) === 32) {
            $ok = (md5($input) === $dbPass);
        } else {
            $ok = hash_equals($dbPass, $input);
        }

        if (!$ok) {
            return back()->withErrors(['password' => 'Password salah.'])->onlyInput('username');
        }

        // ✅ SIMPAN SESSION (ini kunci biar nggak balik login lagi)
        session([
            'user_id'    => (int) $user->id_user,
            'user_level' => (int) $user->level,   // 1 admin, 2 siswa, 3 instruktur, 4 walikelas
            'user_nama'  => (string) ($user->nama ?? $user->username),
        ]);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
