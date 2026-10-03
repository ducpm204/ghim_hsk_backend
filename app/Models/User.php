<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'userName',
        'firstName',
        'middleName',
        'lastName',
        'mobile',
        'email',
        'passwordHash',
        'host',
        'registeredAt',
        'lastLogin',
        'intro',
        'profile',
    ];

    protected $hidden = [
        'passwordHash',
    ];

    protected $authPasswordName = 'passwordHash';

    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return [
            'host' => 'boolean',
            'registeredAt' => 'datetime:d/m/Y H:i:s',
            'lastLogin' => 'datetime:d/m/Y H:i:s',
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
