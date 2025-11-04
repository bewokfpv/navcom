<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    // CHECK IN
    public function checkIn()
    {
        $karyawan_id = session('karyawan_id');

        // Cek apakah sudah check-in hari ini
        $absen = Absensi::where('karyawan_id', $karyawan_id)
                        ->where('tanggal', date('Y-m-d'))
                        ->first();

        if ($absen) {
            return back()->with('error', 'Anda sudah check-in hari ini.');
        }

        Absensi::create([
            'karyawan_id' => $karyawan_id,
            'check_in' => now(),
            'tanggal' => date('Y-m-d')
        ]);

        return back()->with('success', 'Berhasil Check-in!');
    }

    // CHECK OUT
    public function checkOut()
    {
        $karyawan_id = session('karyawan_id');

        $absen = Absensi::where('karyawan_id', $karyawan_id)
                        ->where('tanggal', date('Y-m-d'))
                        ->first();

        if (!$absen) {
            return back()->with('error', 'Anda belum check-in!');
        }

        if ($absen->check_out) {
            return back()->with('error', 'Anda sudah check-out!');
        }

        $absen->update([
            'check_out' => now()
        ]);

        return back()->with('success', 'Berhasil Check-out!');
    }
}
