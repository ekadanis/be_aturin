<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use App\Traits\HttpResponse;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ResetPasswordController extends Controller
{
    use HttpResponse;

    /**
     * Reset user password using token
     */
    public function reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
            ]
        ], [
            'token.required' => 'Token reset password wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar dalam sistem',
            'password.required' => 'Password baru wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        if ($validator->fails()) {
            return $this->error('Validasi gagal', 422, $validator->errors());
        }

        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function (User $user, string $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->save();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return $this->success(null, 'Password berhasil direset. Silakan login dengan password baru Anda.');
            }
            $errorMessages = [
                Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kadaluarsa',
                Password::INVALID_USER => 'User tidak ditemukan',
                Password::RESET_THROTTLED => 'Terlalu banyak percobaan reset password. Silakan coba lagi nanti.',
            ];

            $message = $errorMessages[$status] ?? 'Gagal reset password';
            return $this->error($message, 400);

        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan sistem', 500, ['exception' => $e->getMessage()]);
        }
    }
}
