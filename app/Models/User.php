<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;   // ← បន្ថែមបន្ទាត់នេះ

class User extends Authenticatable
{
    use HasApiTokens;   // ← បន្ថែមបន្ទាត់នេះ (សំខាន់!)

    protected $fillable = [
        'name',
        'email',
        // 'password'   ← លុបចោល ឬ comment បើមាន
    ];

    protected $hidden = [
        // 'password',   ← លុបចោល
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}