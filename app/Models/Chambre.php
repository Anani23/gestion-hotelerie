<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    use HasFactory;

    protected $fillable = ['numero', 'type', 'etage', 'prix_nuit', 'statut', 'description', 'image'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
