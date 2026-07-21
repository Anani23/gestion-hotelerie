<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'poste', 'telephone', 'email', 'date_embauche', 'salaire', 'statut'];

    protected $casts = ['date_embauche' => 'date'];

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function mouvementsStock()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function visitesSurveillees()
    {
        return $this->hasMany(RegistreVisiteur::class, 'gardien_id');
    }

    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }
}
