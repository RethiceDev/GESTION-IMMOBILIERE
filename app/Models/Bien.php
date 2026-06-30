<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bien extends Model
{
    use HasFactory;

    protected $table = 'biens';

    protected $fillable = [
        'description',
        'type_bien',
        'meuble',
        'nombre_de_pieces',
        'surface_habitable',
        'superficie',
        'nombre_salles_bain',
        'nombre_appartements', // corrigé ici
        'adresse',
        'titre_foncier',
        'prix',
        'departement',
        'commune',
        'arrondissement',
        'loyer',
        'avance',
        'caution',
        'acte_propriete',
        'certificat_non_gage',
        'plan_topographique',
        'quitus_fiscal',
        'photo_un',
        'photo_deux',
        'photo_trois',
        'photo_quatre',
        'video',
        'statut',
        'user_id',
    ];

    protected $casts = [
        'meuble' => 'boolean',
        'prix' => 'decimal:2',
        'loyer' => 'decimal:2',
        'avance' => 'decimal:2',
        'caution' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
   

    public function notifications() {
        return $this->hasMany(Notification::class);
    }
}