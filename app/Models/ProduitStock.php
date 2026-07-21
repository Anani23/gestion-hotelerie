<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduitStock extends Model
{
    use HasFactory;

    protected $table = 'produits_stock';

    protected $fillable = ['nom', 'categorie', 'unite', 'quantite', 'seuil_alerte'];

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function getStockBasAttribute()
    {
        return $this->quantite <= $this->seuil_alerte;
    }
}
