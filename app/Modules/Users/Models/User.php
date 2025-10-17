<?php

namespace App\Modules\Users\Models;

use App\Modules\Storage\Models\StorageObject;
use App\Modules\Telegram\Models\Account;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $uuid
 * @property int $is_email_verified
 * @property int $is_phone_verified
 * @property string $login
 * @property string $email
 * @property string $phone
 * @property string $last_name
 * @property string $first_name
 * @property string $second_name
 * @property string $password
 * @property Carbon|null $last_login_at
 * @property Carbon|null $blocked_at
 * @property Carbon|null $blocked_until
 * @property string $recovery_token
 * @property string $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $guarded = [];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'blocked_at' => 'datetime',
        'blocked_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
