<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use App\Traits\HttpResponse;
use Illuminate\Database\Eloquent\Model;

class Alarm extends Model
{
    use Sluggable;

    protected $fillable = [
        'alarm_date_time',
        'is_alarm_enabled',
        'slug'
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
                'source' => ['alarm_date_time', 'id'],
                'method' => function ($string, $separator) {
                    // Format: alarm-2025-06-01-15-30-{id}
                    return 'alarm-' . str_replace([':', ' '], ['-', '-'], substr($this->alarm_date_time, 0, 16)) . '-' . $this->id;
                },
                'includeTrashed' => true,
                'onUpdate' => false,
            ]
        ];
    }
}
