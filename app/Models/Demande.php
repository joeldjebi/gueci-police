<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'promoteur_id',
        'evenement_id',
        'contenu',
        'statut',
        'refuse_par',
        'motif_refus'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }

    public function visa()
    {
        return $this->hasOne(Visa::class);
    }
}
