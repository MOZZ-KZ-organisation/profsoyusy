<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('password');
        $admin = Admin::where('nickname', 'admin')->first();

        if (!$admin && $credentials['password'] === env('ADMIN_PASSWORD')) {
            $hashedPassword = Hash::make($credentials['password']);
            $admin = Admin::create([
                'nickname' => 'admin',
                'password' => $hashedPassword,
            ]);
        }
        if (!Hash::check($credentials['password'], $admin->password)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $token = $admin->createToken('Admin Token')->plainTextToken;
        return response()->json(['token' => $token]);
    }
}
