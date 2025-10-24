<?php

// Dentro de app/Models/User.php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Message;
use App\Models\Rating;

class User extends Authenticatable implements CanResetPassword
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPasswordTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'plain_password',
        'role',
        'status',
        'phone',
        'cpf',
        'car_model',
        'car_year',
        'car_plate',
        'car_photo',
        'profile_photo',
        'curriculum_path',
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

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Verifica se o usuário é um cliente.
     *
     * @return bool
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    /**
     * Verifica se o usuário é um mecânico.
     *
     * @return bool
     */
    public function isMechanic(): bool
    {
        return $this->role === 'mechanic';
    }

    /**
     * Mensagens enviadas pelo usuário.
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Mensagens recebidas pelo usuário.
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Avaliações recebidas pelo mecânico.
     */
    public function receivedRatings()
    {
        return $this->hasMany(Rating::class, 'mechanic_id');
    }

    /**
     * Avaliações feitas pelo cliente.
     */
    public function givenRatings()
    {
        return $this->hasMany(Rating::class, 'client_id');
    }
}