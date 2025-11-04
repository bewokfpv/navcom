<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // ✅ Proteksi admin
        if (!session()->has("admin_logged_in")) {
            return redirect("/admin/login");
        }

        return view("admin.dashboard");
    }
}
