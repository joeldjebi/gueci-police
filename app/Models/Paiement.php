<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'demande_id',
        'promoteur_id',
        'reference_number',
        'montant',
        'canal_paiement',
        'email_client',
        'prenom_client',
        'nom_client',
        'telephone_client',
        'description',
        'statut',
        'url_paiement',
        'reponse_api'
    ];

    protected $casts = [
        'reponse_api' => 'array'
    ];

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }
}
