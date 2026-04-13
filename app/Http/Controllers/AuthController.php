<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorizedResetPasswordRequest;
use App\Http\Requests\DeviceTokenRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyLoginRequest;
use App\Http\Resources\UserResource;
use App\Mail\OtpMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['role_id'] = $data['role_id'] ?? 2; 
		$data['is_active'] = false;
        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['token' => $token], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $user = $request->user();
		if (!$user->is_active) {
			Auth::logout();
			return response()->json(['message' => 'Ваш аккаунт ещё не подтверждён администратором'], 403);
		}
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['access_token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    public function sendCode(SendOtpRequest $request)
    {
        $code = random_int(1000, 9999);
        $email = $request->email;
        EmailVerificationCode::updateOrCreate(
            ['email' => $email],
            [
                'code' => $code,
                'expires_at' => Carbon::now()->addMinutes(10),
            ]
        );
        Mail::to($request->email)->queue(new OtpMail($code));
        return response()->json(['message' => 'Код отправлен на вашу почту.']);
    }

    public function verifyCode(VerifyLoginRequest $request)
    {
        $verification = EmailVerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('expires_at', '>', Carbon::now())
            ->first();
        if (!$verification) {
            return response()->json(['message' => 'Неверный код или код истек.'], 400);
        }
        $verification->delete();
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'NOT_FOUND'], 404);
        }
		if (!$user->is_active) {
			return response()->json(['message' => 'Ваш аккаунт ещё не подтверждён администратором'], 403);
		}
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['token' => $token]);
    }

    public function resetPassword(AuthorizedResetPasswordRequest $request)
    {
        $user = $request->user(); 
        $user->password = Hash::make($request->password);
        $user->save();
        return response()->json(['message' => 'CHANGED'], 200);
    }

    public function saveDeviceToken(DeviceTokenRequest $request)
    {
        $user = auth()->user();
        $user->update(['device_token' => $request->device_token]);
        return response()->json(['message' => 'FCM token saved successfully']);
    }
	
	public function deleteMyAccount(Request $request)
    {
        $user = $request->user();
		$user->delete();
		return response()->json(['message' => 'Ваш аккаунт успешно удален.'], 200);
    }
}
