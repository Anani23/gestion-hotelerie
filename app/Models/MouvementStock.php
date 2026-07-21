<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    use HasFactory;

    protected $table = 'mouvements_stock';

    protected $fillable = ['produit_stock_id', 'employe_id', 'type', 'quantite', 'motif'];

    public function produit()
    {
        return $this->belongsTo(ProduitStock::class, 'produit_stock_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
