<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MatiereFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['CodeMatiere', 'NomMatiere', 'CoeffMatiere', 'CodeNiveau', 'CodeMention'])]
class Matiere extends Model
{
    /** @use HasFactory<MatiereFactory> */
    use HasFactory;

    protected $table = 'matiere';

    protected $primaryKey = 'CodeMatiere';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'CoeffMatiere' => 'integer',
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
     * @return HasMany<Examen, $this>
     */
    public function examens(): HasMany
    {
        return $this->hasMany(Examen::class, 'CodeMatiere', 'CodeMatiere');
    }

    /**
     * @return BelongsToMany<Professeur, $this>
     */
    public function professeurs(): BelongsToMany
    {
        return $this->belongsToMany(Professeur::class, 'enseigner', 'CodeMatiere', 'IdProf')
            ->withPivot('AnneeUniv');
    }
}
