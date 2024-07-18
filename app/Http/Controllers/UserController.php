<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profile()
    {
        return new UserResource(Auth::user());
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $user->update($request->validated());
        return response()->json(['message' => 'Profile updated successfully']);
    }
}

