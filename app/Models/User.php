<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = ['role' => 'editor', 'is_active' => true];

    public const ROLES = ['admin', 'editor'];

    protected $fillable = ['name', 'wp_id', 'username', 'email', 'password', 'role', 'is_active', 'avatar', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Old WordPress password hash that still needs to be upgraded at the next sign-in. */
    public function hasLegacyPassword(): bool
    {
        return \App\Support\WordPressHash::isLegacy((string) $this->getRawOriginal('password'));
    }
}
