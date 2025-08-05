<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-overdue-tasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update task status to "terlambat" if deadline has passed and not completed';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('Running overdue task scheduler at ' . now());
        
         try {
            $affected = DB::table('tasks')
                ->where('task_status', 'belum_selesai')
                ->where('task_deadline', '<', now())
                ->update(['task_status' => 'terlambat']);

            Log::info("Updated $affected overdue tasks");
        } catch (\Exception $e) {
             Log::error('Gagal update tugas: ' . $e->getMessage());
        }
    }
}
