<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ClasseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['CodeNiveau', 'CodeMention'])]
class Classe extends Model
{
    /** @use HasFactory<ClasseFactory> */
    use HasFactory;

    protected $table = 'classe';

    /**
     * Composite primary key (CodeNiveau, CodeMention): query it with
     * {@see self::scopeForClasse()}, not find().
     */
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForClasse(Builder $query, string $codeNiveau, string $codeMention): Builder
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
}
