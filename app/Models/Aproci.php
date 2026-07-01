<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Aproci extends Authenticatable
{
    protected $fillable = [
        'nom',
        'prenoms',
        'email',
        'mobile',
        'password',
        'status',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}