<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EmploiDuTempsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['CodeNiveau', 'CodeMention', 'CodeMatiere', 'IdProf', 'JourSemaine', 'HeureDebut', 'HeureFin', 'Salle', 'AnneeUniv'])]
class EmploiDuTemps extends Model
{
    /** @use HasFactory<EmploiDuTempsFactory> */
    use HasFactory;

    protected $table = 'emploi_du_temps';

    protected $primaryKey = 'IdSeance';

    public $timestamps = false;

    /**
     * @return BelongsTo<Matiere, $this>
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'CodeMatiere', 'CodeMatiere');
    }

    /**
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'IdProf', 'IdProf');
    }

    /**
     * @return BelongsTo<AnneeUniv, $this>
     */
    public function anneeUniv(): BelongsTo
    {
        return $this->belongsTo(AnneeUniv::class, 'AnneeUniv', 'AnneeUniv');
    }

    /**
     * @return HasMany<Presence, $this>
     */
    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class, 'IdSeance', 'IdSeance');
    }
}
