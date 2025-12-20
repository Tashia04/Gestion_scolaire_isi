<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Etablissement extends Model
{
    use HasFactory;
    protected $fillable = ['nom'];

    public function departements()
    {
        return $this->hasMany(Departement::class);
    }
}
