<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory; 
    protected $fillable = ['nom', 
    'domaine',
    'specialite',
    'etablissement_id'
];

    public function etablissements()
    {
        return $this->belongsTo(Etablissement::class);
    }
}
