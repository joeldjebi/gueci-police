<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billetterie extends Model
{
    protected $table = 'billetteries';
    protected $fillable = ['libelle', 'statut'];
}