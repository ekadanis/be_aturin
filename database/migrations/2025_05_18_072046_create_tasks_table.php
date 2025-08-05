<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('task_title', 20)->default('Tak Berjudul');
            $table->text('task_description')->nullable();
            $table->dateTime('task_deadline')->default(DB::raw('NOW() + INTERVAL \'1 day\''));
            $table->time('estimated_task_duration')->default('00:00:00');
            $table->enum('task_status', ['belum_selesai', 'selesai', 'terlambat'])->default('belum_selesai');
            $table->dateTime('task_completed_at')->nullable();
            $table->enum('task_category', [
                'akademik', 'hiburan', 'pekerjaan', 'olahraga',
                'sosial', 'spiritual', 'pribadi', 'istirahat'
            ])->default('akademik');
            $table->foreignId('alarm_id')->nullable()->constrained()->onDelete('set null');
            $table->string('slug')->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
