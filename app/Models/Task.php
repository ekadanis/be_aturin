<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use Sluggable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'task_title',
        'task_description',
        'task_deadline',
        'estimated_task_duration',
        'task_status',
        'task_completed_at',
        'task_category',
        'alarm_id',
        'slug'
    ];

    protected $casts = [
        'task_deadline' => 'datetime',
        'estimated_task_duration' => 'string',
        'task_completed_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Return the slugs for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'task_title',
                'includeTrashed' => true,
                'method' => function ($string, $separator) {
                    return 'task-' . str($string)->slug($separator);
                },
            ]
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alarm()
    {
        return $this->belongsTo(Alarm::class);
    }

    protected static function booted(){
        static::deleting(function ($task) {
            if ($task->alarm) {
                $task->alarm->delete(); // langsung hard delete
            }
        });
    }
}
