<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory; //cette ligne est appelee le trait HasFactory
    protected $fillable = ['matricule','prenom','nom','date_naissance','filiere_id'];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
}
