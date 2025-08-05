<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Traits\HttpResponse;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    use HttpResponse;

    public function register(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255|regex:/^(?!\s*$).+$/',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => 'assets/avatars/profile1.jpg',
        ]);

        if (User::where('email', $validated['email'])->whereNotNull('google_id')->exists()) {
            return $this->error('Email ini sudah digunakan oleh akun Google. Silakan login dengan Google.', 409);
        }

        $token= JWTAuth::fromUser($user);
        return $this->success([
            'user' => $user,],
            'Berhasil Mendaftar. silahkan lanjut untuk Masuk', 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return $this->error('Pengguna tidak ditemukan', 404);
        }

        if ($user->google_id && !$user->password) {
            return $this->error('Email ini terdaftar via Google. Silahkan login dengan Google', 403);
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return $this->error('Password salah', 403);
        }

        $token = JWTAuth::fromUser($user);

        Cache::put('jwt_token_user_'.$user->id, json_encode([
            'token' => $token,
            'user' => $user
        ]), 60*60*24*30);

        return $this->success([
            'token' => $token,
            'user' => $user,
        ], 'Berhasil Masuk');
    }


    public function logout(){
        try{
            $user = Auth::user();
            if($user){
                Cache::forget('jwt_token_user_'.$user->id);
            }
            JWTAuth::invalidate(JWTAuth::getToken());
            return $this->success(null, 'Berhasil Keluar');
        } catch(\Throwable $e){
            return $this->error('Gagal Keluar', 500);
        }
    }

    public function me(Request $request){
        return $this->success(Auth::user(), 'User Info');
    }
}
