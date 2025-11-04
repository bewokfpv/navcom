<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $data = Berita::with('admin')
            ->orderByDesc('id_berita')
            ->get();

        return response()->json($data);
    }
}
