<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
    /**
     * One to One (Un usuario tiene un perfil)
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * One to Many (Un usuario tiene muchos posts)
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Many to Many (Un usuario tiene muchos roles y viceversa)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}
