<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Services\FCMService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendTaskReminders extends Command
{
    protected $signature = 'app:send-task-reminders';
    protected $description = 'Mengirim pengingat tenggat waktu tugas melalui FCM';

    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        parent::__construct();
        $this->fcmService = $fcmService;
    }

    public function handle()
    {
        Log::info('Memulai proses pengingat tugas');

        // Get tasks with deadline in next 24 hours
        $tasks = Task::with('user')
            ->where('task_status', 'belum_selesai')
            ->whereBetween('task_deadline', [now(), now()->addHours(24)])
            ->get();

        $notificationsSent = 0;

        foreach ($tasks as $task) {
            $hoursUntilDeadline = now()->diffInHours($task->task_deadline);

            $title = "Pengingat Tugas";
            $body = "Tugas '{$task->task_title}' akan berakhir dalam {$hoursUntilDeadline} jam";

            $data = [
                'type' => 'task_reminder',
                'task_slug' => $task->slug,
                'deadline' => $task->task_deadline->toISOString()
            ];

            if ($this->fcmService->sendToUser($task->user, $title, $body, $data)) {
                $notificationsSent++;
            }
        }

        Log::info('Task reminder process completed', [
            'tasks_found' => $tasks->count(),
            'notifications_sent' => $notificationsSent
        ]);

        $this->info("Mengirim {$notificationsSent} pengingat tugas dari {$tasks->count()} tugas yang akan datang");
    }
}
