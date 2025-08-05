<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Task;
use App\Traits\HttpResponse;
use Carbon\Carbon;
use COM;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;


class ProfilController extends Controller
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
            'name' => 'required|string|max:20|regex:/^(?!\s*$).+$/',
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

    public function getBannerProfile(){

        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        try{
            $taskCount = Task::where('user_id', $user->id)->whereDate('task_deadline', $today)->count();
            $activiyCount = Activity::where('user_id', $user->id)->where('activity_date', $today)->count();

            return $this->success([
                'user' => [
                    'name' => $user->name,
                    'avatar' => $user->avatar,
                ],
                'today_tasks' => $taskCount,
                'today_activities' => $activiyCount,
            ]);
        }catch(\Exception $e){
            return $this->error('Gagal Menampilkan Banner', 500, [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    public function getGlobalAlarmStatus()
    {
        $user = Auth::user();
        return $this->success([
            'is_global_alarm_enabled' => $user->is_global_alarm_enabled,
        ], 'Status Global Alarm');
    }

    //switch global alarm status
    public function switchGlobalAlarmStatus(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->is_global_alarm_enabled = !$user->is_global_alarm_enabled;
        $user->update();

        return $this->success([
            'is_global_alarm_enabled' => $user->is_global_alarm_enabled,
        ], 'Berhasil mengubah status general alarm');
    }
}
