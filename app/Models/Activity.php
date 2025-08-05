<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use Sluggable, SoftDeletes;

    //protected $primaryKey = 'activity_id';

    protected $fillable = [
        'user_id',
        'activity_title',
        'activity_date',
        'activity_start_time',
        'activity_complete_time',
        'activity_category',
        'alarm_id',
        'slug'
    ];

    protected $casts = [
        'activity_date' => 'date',
        'activity_start_time' => 'datetime:H:i',
        'activity_complete_time' => 'datetime:H:i',
        'deleted_at' => 'datetime',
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
                'source' => 'activity_title',
                'includeTrashed' => true,
                'method' => function ($string, $separator) {
                    return 'activity-' . str($string)->slug($separator);
                },
            ]
        ];
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function alarm(){
        return $this->belongsTo(Alarm::class, 'alarm_id');
    }

    protected static function booted(){
        static::deleting(function ($activity) {
            if ($activity->alarm) {
                $activity->alarm->delete();
            }
        });
    }

}
