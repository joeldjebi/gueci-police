<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'promoteur_id',
        'titre',
        'contenu',
    ];

    public function promoteur()
    {
        return $this->belongsTo(Promoteur::class);
    }
}
