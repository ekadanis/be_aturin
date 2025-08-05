<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('activity_title', 20);
            $table->date('activity_date');
            $table->time('activity_start_time');
            $table->time('activity_complete_time');
            $table->enum('activity_category', [
                'akademik', 'hiburan', 'pekerjaan', 'olahraga', 'sosial', 'spiritual', 'pribadi', 'istirahat'
            ]);
            $table->foreignId('alarm_id')->nullable()->constrained()->onDelete('set null');
            $table->string('slug')->nullable()->unique();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
        $table->foreignId('alarm_id')
              ->nullable(false)
              ->change();
        });
    }
};
