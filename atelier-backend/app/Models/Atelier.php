<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atelier extends Model
{
    protected $fillable = ['titre', 'description', 'date', 'duree', 'places', 'formateur_id'];

    public function formateur() {
        return $this->belongsTo(Formateur::class);
    }

    public function inscriptions() {
        return $this->hasMany(Inscription::class);
    }

}
