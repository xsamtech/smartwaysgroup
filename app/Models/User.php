<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token', 'api_token', 'api_key', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'firstname',
        'lastname',
        'surname',
        'partner_name',
        'about_me',
        'gender',
        'birthdate',
        'country',
        'city',
        'address_1',
        'address_2',
        'p_o_box',
        'currency',
        'email',
        'phone',
        'username',
        'password',
        'avatar_url',
        'cover_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'promo_code_at' => 'datetime',
            'two_factor_email_confirmed_at' => 'datetime',
            'two_factor_phone_confirmed_at' => 'datetime',
            'tips_at_every_login' => 'boolean',
            'is_online' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withPivot('is_selected')->withTimestamps();
    }
}
