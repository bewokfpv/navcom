<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;

class StatusController extends Controller
{
    public function updateStatus(Request $request)
    {
        $karyawan_id = session('karyawan_id');

        if (!$karyawan_id) {
            return redirect('/karyawan/login');
        }

        $request->validate([
            'status' => 'required|in:available,on_field,off'
        ]);

        Karyawan::where('id', $karyawan_id)->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}
