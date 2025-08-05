<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class NavbarProfilController extends Controller
{
    use HttpResponse;

    public function me(Request $request)
    {
        return $this->success(Auth::user(), 'User Info');
    }

    public function editProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:20',
            'avatar' => 'sometimes|string',
        ]);

        try {
            $user->update($validated);
            return $this->success($user, 'Berhasil memperbarui profil');
        } catch (Exception $e) {
            return $this->error('Gagal memperbarui profil', 500, [
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
