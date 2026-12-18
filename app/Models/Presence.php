<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PresenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['NumEtu', 'IdSeance', 'DatePresence', 'Statut', 'Motif'])]
class Presence extends Model
{
    /** @use HasFactory<PresenceFactory> */
    use HasFactory;

    protected $table = 'presence';

    protected $primaryKey = 'IdPresence';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'DatePresence' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Etudiant, $this>
     */
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class, 'NumEtu', 'NumEtu');
    }

    /**
     * @return BelongsTo<EmploiDuTemps, $this>
     */
    public function seance(): BelongsTo
    {
        return $this->belongsTo(EmploiDuTemps::class, 'IdSeance', 'IdSeance');
    }
}
