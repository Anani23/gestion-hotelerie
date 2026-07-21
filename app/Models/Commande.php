<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_restaurant_id', 'employe_id', 'client_id', 'statut', 'notes',
        'type', 'adresse_livraison', 'telephone_livraison', 'livreur_id', 'frais_livraison',
    ];

    public function table()
    {
        return $this->belongsTo(TableRestaurant::class, 'table_restaurant_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }

    public function livreur()
    {
        return $this->belongsTo(Employe::class, 'livreur_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lignes()
    {
        return $this->hasMany(CommandeLigne::class);
    }

    public function getTotalAttribute()
    {
        return $this->lignes->sum(fn ($ligne) => $ligne->quantite * $ligne->prix_unitaire);
    }

    public function getTotalGeneralAttribute()
    {
        return $this->total + $this->frais_livraison;
    }
}
