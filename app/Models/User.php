<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Kyslik\ColumnSortable\Sortable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, Sortable;

    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'first_name',
        'middle_name',
        'last_name',
        'mobile',
        'email',
        'password_hash',
        'host',
        'registered_at',
        'last_login',
        'intro',
        'profile',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $authPasswordName = 'password_hash';

    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return [
            'host' => 'boolean',
            'registered_at' => 'datetime:d/m/Y H:i:s',
            'last_login' => 'datetime:d/m/Y H:i:s',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
