<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ProfesseurFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['NomProf', 'PrenomProf', 'EmailProf', 'TelProf', 'GradeProf', 'SpecialiteProf', 'DateRecrutement'])]
class Professeur extends Model
{
    /** @use HasFactory<ProfesseurFactory> */
    use HasFactory;

    protected $table = 'professeur';

    protected $primaryKey = 'IdProf';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DateRecrutement' => 'date',
        ];
    }

    /**
     * @return BelongsToMany<Matiere, $this>
     */
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'enseigner', 'IdProf', 'CodeMatiere')
            ->withPivot('AnneeUniv');
    }

    /**
     * @return HasMany<EmploiDuTemps, $this>
     */
    public function seances(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class, 'IdProf', 'IdProf');
    }
}
