<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 🔍 GET ALL USERS
    public function index()
    {
        return response()->json(User::all());
    }

    // ➕ CREATE USER
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|string',
            'phone' => 'nullable|string|max:20', // 🔥 TAMBAH INI
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('users', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'phone' => $request->phone, // 🔥 TAMBAH INI
            'photo' => $photoPath
        ]);

        return response()->json($user, 201);
    }

    // 🔍 GET DETAIL
    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('users', 'public');
            $user->photo = $photoPath;
        }

        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
            'role' => $request->role ?? $user->role,
            'phone' => $request->phone ?? $user->phone, // 🔥 TAMBAH
        ]);

        return response()->json($user);
    }

    // 🗑 DELETE
    public function destroy($id)
    {
        User::destroy($id);
        return response()->json(['message' => 'User deleted']);
    }
}
