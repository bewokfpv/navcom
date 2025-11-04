<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // CREATE (POST)
    public function store(Request $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'kelas' => $request->kelas
        ]);

        return response()->json($user);
    }

    // READ (GET)
    public function index()
    {
        return User::all();
    }

    // UPDATE (PUT)
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->update([
            'nama' => $request->nama,
            'kelas' => $request->kelas
        ]);

        return response()->json($user);
    }

    // DELETE
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
