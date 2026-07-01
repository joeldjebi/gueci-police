<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promoteur extends Model
{
    use HasFactory;

    protected $table = 'promoteurs';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mobile',
        'status',
        'password'
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function visas()
    {
        return $this->hasMany(Visa::class);
    }
}
