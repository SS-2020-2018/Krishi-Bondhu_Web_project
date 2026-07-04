<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'farmer' | 'admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFarmer(): bool
    {
        return $this->role === 'farmer';
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function crops()
    {
        return $this->hasMany(Crop::class, 'farmer_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'farmer_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'farmer_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'user_id');
    }

    public function savedTips()
    {
        return $this->hasMany(SavedTip::class, 'farmer_id');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'farmer_id');
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class, 'farmer_id');
    }
}
