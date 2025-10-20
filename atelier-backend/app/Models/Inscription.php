<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = ['participant_nom', 'participant_email', 'atelier_id'];

    public function atelier()
    {
        return $this->belongsTo(Atelier::class);
    }
}
