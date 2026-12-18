<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EnseignerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['IdProf', 'CodeMatiere', 'AnneeUniv'])]
class Enseigner extends Model
{
    /** @use HasFactory<EnseignerFactory> */
    use HasFactory;

    protected $table = 'enseigner';

    /**
     * Composite primary key (IdProf, CodeMatiere, AnneeUniv).
     */
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @return BelongsTo<Professeur, $this>
     */
    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'IdProf', 'IdProf');
    }

    /**
     * @return BelongsTo<Matiere, $this>
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'CodeMatiere', 'CodeMatiere');
    }

    /**
     * @return BelongsTo<AnneeUniv, $this>
     */
    public function anneeUniv(): BelongsTo
    {
        return $this->belongsTo(AnneeUniv::class, 'AnneeUniv', 'AnneeUniv');
    }
}
