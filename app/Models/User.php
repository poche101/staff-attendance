<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'username', 'password', 'role', 'department'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Admins and organisers without a department manage every session; a department organiser only their own department's. */
    public function canManage(MeetingSession $session): bool
    {
        return $this->isAdmin() || !$this->department || $this->department === $session->department;
    }
}
