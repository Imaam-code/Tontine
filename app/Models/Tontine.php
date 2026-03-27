<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'montant_cotisation',
        'date_debut',
        'date_fin',
        'nombre_tours',
        'statut'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant_cotisation' => 'decimal:2',
    ];

    // Relation avec Cotisation
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    // Relation avec Tour
    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    // Relation avec Membre via Cotisation
    public function membres()
    {
        return $this->belongsToMany(Membre::class, 'cotisations')->distinct();
    }
}
