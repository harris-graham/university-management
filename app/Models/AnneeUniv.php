<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AnneeUnivFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['AnneeUniv'])]
class AnneeUniv extends Model
{
    /** @use HasFactory<AnneeUnivFactory> */
    use HasFactory;

    protected $table = 'anneeuniv';

    protected $primaryKey = 'AnneeUniv';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return HasMany<Etudiant, $this>
     */
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class, 'AnneeUniv', 'AnneeUniv');
    }
}
