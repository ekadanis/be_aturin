<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Task;
use App\Traits\HttpResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class ScheduleDashboardController extends Controller
{
    use HttpResponse;

    public function scheduleByCategoryAndDate(Request $request){

        $validated = $request->validate([
            'date' => 'required|date',
            'category' => 'nullable|in:akademik, hiburan, pekerjaan, olahraga, sosial, spritual, pribadi, istirahat',
        ]);

        try {
            $query = Activity::where('user_id', Auth::id())
                ->whereDate('activity_date', $validated['date']);


            //filter berdasarkan kategori yg dipilih
            if(!empty($validated['category'])) {
                $query->where('activity_category', $validated['category']);
            }

            $activities = $query->orderBy('activity_start_time', 'asc')->get();

            $message = empty($validated['category'])
                ? "Berhasil menampilkan semua aktivitas berdasarkan tanggal yang dipilih"
                : "Berhasil menampilkan Aktivitas untuk kategori '{$validated['category']}' pada tanggal yang dipilih.";

            return $this->success($activities, $message);
        } catch (Exception $e) {
            return $this->error('Gagal menmapilkan aktivitas', 500, [
                'exception' => $e->getMessage()
            ]);
        }
    }

    /**
     * Buat card detail jadwal/aktivitas berdasarkan tanggal
     */
    public function schedulesDetailByDate(Request $request) {
        $validated = $request->validate([
            'date' => 'required|date',
        ]);

        try {
            $activities = Activity::where('user_id', Auth::id())
            ->where('activity_date', $validated['date'])
            ->orderBy('activity_start_time', 'asc')
            ->get();

            $tasks = Task::where('user_id', Auth::id())
            ->whereDate('task_deadline', $validated['date'])
            ->orderBy('task_deadline', 'asc')
            ->get();

            return $this->success([
                'activities' => $activities,
                'tasks' => $tasks],
                'Berhasil menampilkan detail jadwal yang dipilih.');
        } catch (Exception $e) {
            return $this->error('Gagal menampilkan jadwal yang dipilih', 500, [
                'exception' => $e->getMessage()
            ]);
        }
    }
}
