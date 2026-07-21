<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TableRestaurant extends Model
{
    use HasFactory;

    protected $table = 'tables_restaurant';

    protected $fillable = ['numero', 'capacite', 'statut'];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'table_restaurant_id');
    }
}
