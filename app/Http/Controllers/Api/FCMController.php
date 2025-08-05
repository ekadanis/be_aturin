<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FCMService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class FCMController extends Controller
{
    use HttpResponse;

    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Register device token for push notifications
     */
    public function registerToken(Request $request)
    {
        $validated = $request->validate([
            'device_token' => 'required|string'
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->device_token = $validated['device_token'];
            $user->save();

            return $this->success(null, 'Token perangkat berhasil didaftarkan');
        } catch (Exception $e) {
            return $this->error('Gagal mendaftar token perangkat', 500, [
                'exception' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send test notification
     */
    public function sendTestNotification(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string|max:255'
        ]);

        try {
            $user = Auth::user();
            $result = $this->fcmService->sendToUser(
                $user,
                $validated['title'],
                $validated['body'],
                ['type' => 'test']
            );

            if ($result) {
                return $this->success(null, 'Notifikasi percobaan sudah dimasukkan ke dalam queue');
            } else {
                return $this->error('Gagal memasukkan notifikasi ke dalam queue - periksa token perangkat dan pengaturan alarm');
            }
        } catch (Exception $e) {
            return $this->error('Gagal mengirim notifikasi percobaan', 500, [
                'exception' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send broadcast notification (admin only)
     */
    public function sendBroadcast(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string|max:255'
        ]);

        try {
            $count = $this->fcmService->sendBroadcast(
                $validated['title'],
                $validated['body'],
                ['type' => 'broadcast']
            );

            return $this->success([
                'users_notified' => $count
            ], 'Notifikasi Broadcast sudah dimasukkan ke dalam queue');
        } catch (Exception $e) {
            return $this->error('Gagal mengirim notifikasi Broadcast', 500, [
                'exception' => $e->getMessage()
            ]);
        }
    }
}
