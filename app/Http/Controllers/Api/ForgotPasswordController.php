<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use App\Traits\HttpResponse;

class ForgotPasswordController extends Controller
{
    use HttpResponse;

    /**
     * Send a reset link to the user's email address.
     */
    public function sendResetLinkEmail(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar'
        ]);

        if($validator->fails()){
            return $this->error('Validasi gagal', 422, $validator->errors());
        }

        try {
            //kirim link reset
            $status = Password::sendResetLink($request->only('email'));

            if($status === Password::RESET_LINK_SENT) {
                return $this->success(null, 'Link reset password telah dikirim ke emailmu.');
            }

            return $this->error('Gagal mengirim link reset password. Silahkan coba lagi.');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan sistem', 500, ['exception' => $e->getMessage()]);
        }
    }
}
