<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Licence extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'document',
        'promoteur_id',
        'created_by',
        'statut',
        'date_generate_at',
        'date_expire_at'
    ];

    protected $casts = [
        'date_generate_at' => 'date',
        'date_expire_at' => 'date',
        'statut' => 'boolean'
    ];

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }

    public function createur()
    {
        return $this->belongsTo(Promoteur::class, 'created_by');
    }
}
