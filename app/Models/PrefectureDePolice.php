<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrefectureDePolice extends Model
{
    protected $table = 'prefecture_de_polices';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'adresse',
        'police_id',
        'status'
    ];

    /**
     * Get the police officers for the prefecture.
     */
    public function police()
    {
        return $this->hasMany(Police::class, 'id', 'police_id');
    }

    /**
     * Get the administrator of the prefecture.
     */
    public function administrator()
    {
        return $this->belongsTo(Police::class, 'police_id');
    }
}
