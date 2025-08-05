<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Cviebrock\EloquentSluggable\Sluggable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable, Sluggable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'slug',
        'avatar',
        'is_global_alarm_enabled',
        'google_id',
        'provider',
        'device_token'
    ];

    protected $hidden = [
        'password',
        'device_token'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
                'includeTrashed' => true,
            ]
        ];
    }

    public function getSlugSource(): string
    {
        return 'name';
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
