<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Traits\HttpResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Services\FCMService;

class TaskController extends Controller
{
    use HttpResponse;
    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        return $this->success($tasks);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_title' => 'required|string|max:20',
            'task_description' => 'nullable|string|max:50',
            'task_deadline' => 'required|date',
            'estimated_task_duration' => 'required|date_format:H:i',
            'task_category' => 'required|in:akademik,hiburan,pekerjaan,olahraga,sosial,spiritual,pribadi,istirahat',
            'task_status' =>'nullable|in:belum_selesai,selesai,terlambat',
            'alarm_id' => 'nullable|exists:alarms,id',
        ]);

        try {
            $task = Task::create(array_merge($validated, [
                'user_id' => Auth::id()
            ]))->refresh();;

            // Tambahkan: Masukkan ke queue FCM jika alarm aktif
            $user = Auth::user();
            $title = "Reminder Tugas: " . $task->task_title;
            $body = "Deadline tugas pada: " . Carbon::parse($task->task_deadline)->format('d M Y H:i');
            $deadline = Carbon::parse($task->task_deadline);
            $reminderTime = $deadline->copy()->subHour();

            $this->fcmService->sendScheduledNotification(
                $user, $title, $body, $reminderTime, [
                    'type' => 'task_reminder',
                    'task_id' => $task->id,
                ]
            );

            return $this->success($task, 'Berhasil membuat tugas');
        } catch (Exception $e) {
            return $this->error('Gagal membuat tugas', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $task = Task::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
        return $this->success($task);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $slug)
    {
        try{
            $task = Task::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();

            $validated = $request->validate([
                'task_title' => 'sometimes|string|max:20',
                'task_description' => 'sometimes|string|max:50',
                'task_deadline' => 'sometimes|date',
                'estimated_task_duration' => 'sometimes|date_format:H:i',
                'task_status' => 'sometimes|in:belum_selesai,selesai,terlambat',
                'task_category' => 'sometimes|in:akademik,hiburan,pekerjaan,olahraga,sosial,spiritual,pribadi,istirahat',
                'alarm_id' => 'sometimes|nullable|exists:alarms,id',
                'task_completed_at' => 'sometimes|date',
            ]);

            $oldDeadline = $task->task_deadline;
            $task->update($validated);

            // Kalau deadline diubah, reschedule notifikasi (queue)
            if (isset($validated['task_deadline']) && $validated['task_deadline'] !== $oldDeadline) {
                $user = Auth::user();
                $title = "Reminder Tugas: " . $task->task_title;
                $body = "Deadline tugas pada: " . Carbon::parse($task->task_deadline)->format('d M Y H:i');
                $deadline = Carbon::parse($task->task_deadline);
                $reminderTime = $deadline->copy()->subHour();

                $this->fcmService->sendScheduledNotification(
                    $user, $title, $body, $reminderTime, [
                        'type' => 'task_reminder',
                        'task_id' => $task->id,
                    ]
                );
            }

            return $this->success($task, 'Berhasil memperbarui tugas');
        }catch(\Exception $e){
            return $this->error('Gagal memperbarui tugas', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        try{
            $task = Task::where('slug', $slug)->where('user_id', Auth::id())->firstOrFail();
            $task->delete();

            return $this->success(null, 'Berhasil menghapus tugas');
        }catch(\Exception $e){
            return $this->error('Gagal menghapus tugas', 500, ['exception' => $e->getMessage()]);
        }

    }

    public function getTasksToday(){

        $today = Carbon::today()->toDateString();

        try{
            $tasks = Task::where('user_id', Auth::id())
            ->whereDate('task_deadline', $today)
            ->get();
            // dd(Auth::id());

            return $this->success($tasks, 'Berhasil menampilkan tugas');
        }catch(\Exception $e){
            return $this->error('Gagal menampilkan tugas', 500, ['exception' => $e->getMessage()]);
        }
    }

    public function getUnCompletedTasksToday(){

        $today = Carbon::today()->toDateString();

        try{
            $tasks = Task::where('user_id', Auth::id())
            ->whereDate('task_deadline', $today)
            ->whereIn('task_status', ['belum_selesai', 'terlambat'])
            ->get();
            // dd(Auth::id());

            return $this->success($tasks, 'Berhasil menampilkan tugas');
        }catch(\Exception $e){
            return $this->error('Gagal menampilkan tugas', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Display Task, by statusnya
     */
    public function taskByStatus(Request $request) {
        //validasi untuk status
        $validated = $request->validate([
            'status' => 'required|in:belum_selesai,selesai,terlambat',
        ]);

        try {
            $tasks = Task::where('user_id', Auth::id())
                ->where('task_status', $validated['status'])
                ->orderBy('task_deadline', 'asc')
                ->get();

            $statusLabels = [
                'belum_selesai' => 'Belum Selesai',
                'selesai' => 'Selesai',
                'terlambat' => 'Terlambat'
            ];

            return $this->success([
                'status' => $validated['status'],
                'status_label' => $statusLabels[$validated['status']],
                'total_tasks' => $tasks->count(),
                'tasks' => $tasks,
            ], "Berhasil menampilkan tugas dengan status '{$statusLabels[$validated['status']]}'");
        } catch (\Exception $e) {
            return $this->error('Gagal menampilkan tugas dengan status', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Count late task
     */
    public function countLateTasks(){
        try {
            $completedLateTasksCount = Task::where('user_id', Auth::id())
            ->where('task_status', 'selesai')
            ->whereColumn('task_deadline', '<', 'task_completed_at')
            ->count();

            $overdueTasksCount = Task::where('user_id', Auth::id())
            ->where('task_status', 'terlambat')
            ->count();

            return $this->success([
                'completed_late_tasks' => $completedLateTasksCount,
                'overdue_tasks' => $overdueTasksCount
            ], 'Berhasil menampilkan total tugas yang terlambat');
        } catch (\Exception $e) {
            return $this->error('Gagal menampilkan total tugas yang terlambat ', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Get Dashboard summary
     */
    public function getDashboardSummary(){
        try{
            $userId = Auth::id();
            $now = Carbon::now();

            $summary = [
                'total_tasks' => Task::where('user_id', $userId)->count(),
                'completed_tasks' => Task::where('user_id', $userId)
                    ->where('task_status', 'selesai')
                    ->count(),
                'pending_tasks' => Task::where('user_id', $userId)
                    ->where('task_status', 'belum_selesai')
                    ->count(),
                'overdue_tasks' => Task::where('user_id', $userId)
                    ->where('task_status', 'terlambat')
                    ->count(),
                'completed_on_time' => Task::where('user_id', $userId)
                    ->where('task_status', 'selesai')
                    ->whereColumn('task_deadline', '>=', 'task_completed_at')
                    ->count(),
                'completed_late' => Task::where('user_id', $userId)
                    ->where('task_status', 'selesai')
                    ->whereColumn('task_deadline', '<', 'task_completed_at')
                    ->count(),
                'today_tasks' => Task::where('user_id', $userId)
                    ->whereDate('task_deadline', $now->toDateString())
                    ->count(),
            ];

            return $this->success($summary, 'Berhasil menampilkan ringkasan dasbor');
        }
        catch (\Exception $e) {
            return $this->error('Gagal menampilkan ringkasan dasbor', 500, ['exception' => $e->getMessage()]);
        }
    }
}
