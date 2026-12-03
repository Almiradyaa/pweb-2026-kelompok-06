<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function avatarUrl(): string
    {
        if (blank($this->avatar)) {
            return asset('images/Doodle masuk.png');
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        $trimmed = ltrim($this->avatar, '/');

        if (Str::startsWith($trimmed, ['images/', 'storage/'])) {
            return asset($trimmed);
        }

        if (Storage::disk('public')->exists($trimmed)) {
            return asset('storage/' . $trimmed);
        }

        return asset('images/Doodle masuk.png');
    }

    public function isPustakawan(): bool
    {
        return $this->role === 'pustakawan';
    }

    public function isAnggota(): bool
    {
        return $this->role === 'anggota';
    }

    /**
     * Get the anggota profile associated with the user.
     */
    public function anggota(): HasOne
    {
        return $this->hasOne(Anggota::class);
    }
}