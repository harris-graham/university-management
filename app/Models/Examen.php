<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\ExamenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $CodeExam
 * @property string $CodeNiveau
 * @property string $CodeMention
 * @property string $CodeMatiere
 * @property Carbon $DateExam
 * @property string|null $AnneeUniv
 */
#[Fillable(['CodeExam', 'CodeNiveau', 'CodeMention', 'CodeMatiere', 'DateExam', 'AnneeUniv'])]
class Examen extends Model
{
    /** @use HasFactory<ExamenFactory> */
    use HasFactory;

    protected $table = 'examen';

    protected $primaryKey = 'CodeExam';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DateExam' => 'date',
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
     * @return BelongsTo<Matiere, $this>
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'CodeMatiere', 'CodeMatiere');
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
        return $this->hasMany(Controle::class, 'CodeExam', 'CodeExam');
    }
}
