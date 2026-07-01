<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'promoteur_id',
        'evenement_id',
        'demande_id',
        'statut',
        'user_id',
        'refuse_par',
        'motif_refus'
    ];

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
