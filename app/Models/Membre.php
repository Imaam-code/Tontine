<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'date_inscription',
        'est_actif'
    ];

    // Conversion des types de données
    protected $casts = [
        'date_inscription' => 'date',
        'est_actif' => 'boolean',
    ];

    // Relation avec les cotisations
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    // Relation avec les tours en tant que bénéficiaire
    public function toursCommeBeneficiaire()
    {
        return $this->hasMany(Tour::class, 'beneficiaire_id');
    }

    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }


}
