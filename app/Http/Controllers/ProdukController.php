<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $data = Produk::with('admin')
            ->orderByDesc('id_produk')
            ->get();

        return response()->json($data);
    }
}
