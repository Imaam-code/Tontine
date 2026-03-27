<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'membre_id',
        'tontine_id',
        'tour_id',
        'montant',
        'date_cotisation',
        'statut',
        'reference_paiement'
    ];

    protected $casts = [
        'date_cotisation' => 'date',
        'montant' => 'decimal:2',
    ];

    // Relations
    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
