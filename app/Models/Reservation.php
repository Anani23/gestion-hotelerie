<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'chambre_id', 'date_arrivee', 'date_depart',
        'nombre_personnes', 'statut', 'notes',
    ];

    protected $casts = [
        'date_arrivee' => 'date',
        'date_depart' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

    public function getNombreNuitsAttribute()
    {
        return max(1, $this->date_arrivee->diffInDays($this->date_depart));
    }
}
