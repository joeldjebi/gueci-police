<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PrefectureDePolice;

class Visa extends Model
{
    use HasFactory;

    protected $fillable = [
        'promoteur_id',
        'evenement_id',
        'demande_id',
        'aproci_id',
        'police_id',
        'prefecture_de_police_id',
        'numero',
        'date_emission',
        'date_expiration',
    ];

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function aproci()
    {
        return $this->belongsTo(Aproci::class);
    }

    public function prefecture()
    {
        return $this->belongsTo(PrefectureDePolice::class, 'prefecture_de_police_id');
    }

    public function police()
    {
        return $this->belongsTo(Police::class);
    }
}
