<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'tontine_id',
        'numero_tour',
        'date_tour',
        'beneficiare_id',
        'montant_total',
        'statut'
    ];

    protected $casts = [
        'date_tour' => 'date',
        'montant_total' => 'decimal:2',

    ];

    // Relations
    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }
    public function beneficiaire()
    {
        return $this->belongsTo(Membre::class, 'beneficiare_id');
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }
}
