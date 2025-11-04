<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function loginPage()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            "email" => "required",
            "password" => "required"
        ]);

        // ✅ Login admin simple
        if ($request->email === "admin@navcom.com" && $request->password === "navcom123") {
            session(["admin_logged_in" => true]);
            return redirect("/admin/dashboard");
        }

        return back()->with("error", "Email atau password salah.");
    }

    public function logout()
    {
        session()->forget("admin_logged_in");
        return redirect("/admin/login");
    }
}
