<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = ['reservation_id', 'montant_total', 'montant_paye', 'mode_paiement', 'statut'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function getMontantRestantAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }
}
