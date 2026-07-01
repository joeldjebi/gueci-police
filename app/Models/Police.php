<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Police extends Authenticatable
{

    protected $table = 'police';

    protected $fillable = [
        'role',
        'nom',
        'prenoms',
        'email',
        'mobile',
        'status',
        'password',
        'created_by'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the prefecture that owns the police.
     */
    public function prefecture()
    {
        return $this->hasOne(PrefectureDePolice::class, 'police_id');
    }
}