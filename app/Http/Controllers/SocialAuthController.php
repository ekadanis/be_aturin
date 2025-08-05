<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Traits\HttpResponse;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;


class SocialAuthController extends Controller
{
    use HttpResponse;

    public function redirect(){
        /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
        $provider = Socialite::driver('google');

        return ($provider)->stateless()->redirect();
    }

    public function callback(){
        try{
            /** @var \Laravel\Socialite\Two\AbstractProvider $providerInstance */
            $providerInstance = Socialite::driver('google');

            $socialUser = $providerInstance->stateless()->user();
            $email = $socialUser->getEmail();

            $user = User::where('email', $email)->first();

            if ($user) {
                // manual register -> sign-in google
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $socialUser->getId(),
                        'provider' => 'google',
                    ]);
                }
            } else {
                // register via google
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $email,
                    'password' => Hash::make(Str::random(32)), // biar gabisa login manual
                    'google_id' => $socialUser->getId(),
                    'provider' => 'google',
                ]);
            }

            $token = JWTAuth::fromUser($user);

            Cache::put('jwt_token_user_' . $user->id, json_encode([
                'token' => $token,
                'user' => $user
            ]), 60 * 60 * 24 * 30);

            return redirect()->to("http://aturin-app.com/home?token={$token}");

        }catch(Exception $e){
            return $this->error('Gagal akses', 500, ['exception' => $e->getMessage()]);
        }
    }
}
