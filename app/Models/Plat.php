<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'categorie', 'prix', 'disponible', 'image'];

    protected $casts = ['disponible' => 'boolean'];

    public function commandeLignes()
    {
        return $this->hasMany(CommandeLigne::class);
    }
}
