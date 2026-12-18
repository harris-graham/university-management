<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\NiveauFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['NumNiveau', 'CodeNiveau', 'NomNiveau', 'NomCycle'])]
class Niveau extends Model
{
    /** @use HasFactory<NiveauFactory> */
    use HasFactory;

    protected $table = 'niveau';

    protected $primaryKey = 'NumNiveau';

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @return HasMany<Classe, $this>
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class, 'CodeNiveau', 'CodeNiveau');
    }

    /**
     * @return HasMany<Etudiant, $this>
     */
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class, 'CodeNiveau', 'CodeNiveau');
    }

    /**
     * @return HasMany<Matiere, $this>
     */
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class, 'CodeNiveau', 'CodeNiveau');
    }
}
