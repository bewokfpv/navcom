<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanAuthController extends Controller
{
    // Tampilkan form login
    public function loginPage()
    {
        return view('karyawan.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $karyawan = Karyawan::where('email', $request->email)->first();

        if (!$karyawan || !Hash::check($request->password, $karyawan->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        // Simpan sesi sederhana (Step 5 akan kita rapikan pakai middleware)
        session(['karyawan_id' => $karyawan->id, 'karyawan_nama' => $karyawan->nama]);

        return redirect('/karyawan/dashboard');
    }

    // Logout
    public function logout()
    {
        session()->forget(['karyawan_id', 'karyawan_nama']);
        return redirect('/karyawan/login');
    }
}
