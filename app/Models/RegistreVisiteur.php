<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistreVisiteur extends Model
{
    use HasFactory;

    protected $table = 'registre_visiteurs';

    protected $fillable = ['nom_visiteur', 'motif', 'chambre_id', 'gardien_id', 'heure_entree', 'heure_sortie'];

    protected $casts = [
        'heure_entree' => 'datetime',
        'heure_sortie' => 'datetime',
    ];

    public function chambre()
    {
        return $this->belongsTo(Chambre::class);
    }

    public function gardien()
    {
        return $this->belongsTo(Employe::class, 'gardien_id');
    }
}
