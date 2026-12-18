<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MentionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['CodeMention', 'NomMention'])]
class Mention extends Model
{
    /** @use HasFactory<MentionFactory> */
    use HasFactory;

    protected $table = 'mention';

    protected $primaryKey = 'CodeMention';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return HasMany<Classe, $this>
     */
    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class, 'CodeMention', 'CodeMention');
    }

    /**
     * @return HasMany<Etudiant, $this>
     */
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class, 'CodeMention', 'CodeMention');
    }
}
