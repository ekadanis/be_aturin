<?php

namespace App\Services;

use App\Jobs\SendFCMNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class FCMService
{
    /**
     * Send notification to specific user
     */
    public function sendToUser(User $user, string $title, string $body, array $data = [])
    {
        if (!$user->device_token) {
            Log::warning('User ini tidak memiliki token', ['user_id' => $user->id]);
            return false;
        }

        if (!$user->is_global_alarm_enabled) {
            Log::info('User ini telah menonaktifkan alarm global', ['user_id' => $user->id]);
            return false;
        }

        SendFCMNotification::dispatch($user->device_token, $title, $body, $data);
        return true;
    }

    /**
     * Send scheduled notification (for task reminders)
     */
    public function sendScheduledNotification(User $user, string $title, string $body, Carbon $scheduledTime, array $data = [])
    {
        if (!$user->device_token || !$user->is_global_alarm_enabled) {
            return false;
        }

        SendFCMNotification::dispatch($user->device_token, $title, $body, $data)
            ->delay($scheduledTime);

        return true;
    }

    /**
     * Send broadcast notification to all users
     */
    public function sendBroadcast(string $title, string $body, array $data = [])
    {
        $users = User::whereNotNull('device_token')
            ->where('is_global_alarm_enabled', true)
            ->get();

        foreach ($users as $user) {
            SendFCMNotification::dispatch($user->device_token, $title, $body, $data);
        }

        Log::info('Notifikasi Broadcast sudah dimasukkan ke dalam queue', [
            'users_count' => $users->count(),
            'title' => $title
        ]);

        return $users->count();
    }

    // public function cancelScheduledNotification($taskId)
    // {
    //     Redis::set('cancel_task_reminder:' . $taskId, true);
    // }
}
