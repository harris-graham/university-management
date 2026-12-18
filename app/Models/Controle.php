<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ControleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['CodeExam', 'NumEtu', 'Note'])]
class Controle extends Model
{
    /** @use HasFactory<ControleFactory> */
    use HasFactory;

    protected $table = 'controle';

    /**
     * Composite primary key (CodeExam, NumEtu): update or delete through
     * a query on both columns, not through the model instance.
     */
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Note' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Examen, $this>
     */
    public function examen(): BelongsTo
    {
        return $this->belongsTo(Examen::class, 'CodeExam', 'CodeExam');
    }

    /**
     * @return BelongsTo<Etudiant, $this>
     */
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class, 'NumEtu', 'NumEtu');
    }
}
