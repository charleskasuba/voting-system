<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role', 'national_id', 'is_verified'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_verified' => 'boolean'];

    public function candidateProfile()
    {
        return $this->hasOne(Candidate::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCandidate()
    {
        return $this->role === 'candidate';
    }
}
