<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RdvPromoteur extends Model
{
    use HasFactory;

    protected $table = 'rdv_promoteurs';

    protected $fillable = [
        'prefecture_de_police_id',
        'promoteur_id',
        'demande_id',
        'date_et_heure',
        'description',
        'fichier',
        'created_by',
        'provenance'
    ];

    protected $casts = [
        'date_et_heure' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function prefectureDePolice()
    {
        return $this->belongsTo(PrefectureDePolice::class, 'prefecture_de_police_id');
    }

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(Aproci::class, 'created_by');
    }
}