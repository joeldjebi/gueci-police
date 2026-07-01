<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'promoteur_id',
        'ville_id',
        'commune_id',
        'categorie_evenement_id',
        'titre',
        'description',
        'lieu',
        'date',
        'heure',
        'status'
    ];

    protected $casts = [
        'date' => 'date',
        'heure' => 'datetime:H:i',
        'status' => 'boolean'
    ];

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function visas()
    {
        return $this->hasMany(Visa::class);
    }

    public function categorie_evenement()
    {
        return $this->belongsTo(Categorie_evenement::class);
    }
}
