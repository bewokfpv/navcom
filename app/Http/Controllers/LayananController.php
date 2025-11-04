<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $data = Layanan::with('admin')
            ->orderByDesc('id_layanan')
            ->get();

        return response()->json($data);
    }
}
