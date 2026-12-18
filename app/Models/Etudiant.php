<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\EtudiantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $NumEtu
 * @property string $NomEtu
 * @property string $PrenomEtu
 * @property Carbon|null $DateNaiss
 * @property string|null $CinEtu
 * @property string $SexeEtu
 * @property string $NationEtu
 * @property string|null $TelEtu
 * @property string|null $AdresseEtu
 * @property string|null $EmailEtu
 * @property Carbon|null $DateInscr
 * @property string|null $AnneeUniv
 * @property string $CodeNiveau
 * @property string $CodeMention
 */
#[Fillable(['NomEtu', 'PrenomEtu', 'DateNaiss', 'CinEtu', 'SexeEtu', 'NationEtu', 'TelEtu', 'AdresseEtu', 'EmailEtu', 'DateInscr', 'AnneeUniv', 'CodeNiveau', 'CodeMention'])]
class Etudiant extends Model
{
    /** @use HasFactory<EtudiantFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'etudiant';

    protected $primaryKey = 'NumEtu';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DateNaiss' => 'date',
            'DateInscr' => 'date',
        ];
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    protected function scopeForClasse(Builder $query, string $codeNiveau, string $codeMention): Builder
    {
        return $query->where('CodeNiveau', $codeNiveau)->where('CodeMention', $codeMention);
    }

    /**
     * @return BelongsTo<Niveau, $this>
     */
    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class, 'CodeNiveau', 'CodeNiveau');
    }

    /**
     * @return BelongsTo<Mention, $this>
     */
    public function mention(): BelongsTo
    {
        return $this->belongsTo(Mention::class, 'CodeMention', 'CodeMention');
    }

    /**
     * @return BelongsTo<AnneeUniv, $this>
     */
    public function anneeUniv(): BelongsTo
    {
        return $this->belongsTo(AnneeUniv::class, 'AnneeUniv', 'AnneeUniv');
    }

    /**
     * @return HasMany<Controle, $this>
     */
    public function controles(): HasMany
    {
        return $this->hasMany(Controle::class, 'NumEtu', 'NumEtu');
    }

    /**
     * @return HasMany<Presence, $this>
     */
    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class, 'NumEtu', 'NumEtu');
    }
}
