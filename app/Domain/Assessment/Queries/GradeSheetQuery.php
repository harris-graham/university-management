<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Queries;

use App\Domain\Assessment\Data\GradeSheetRow;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Support\Collection;

/**
 * Every active student of the exam's class with their grade (null when absent).
 * Two queries whatever the class size, instead of one per student.
 */
final class GradeSheetQuery
{
    /**
     * @return Collection<int, GradeSheetRow>
     */
    public function get(Examen $exam): Collection
    {
        $grades = Controle::query()
            ->where('CodeExam', $exam->CodeExam)
            ->whereNotNull('Note')
            ->get(['NumEtu', 'Note'])
            ->mapWithKeys(fn (Controle $controle): array => [(int) $controle->NumEtu => (float) $controle->Note]);

        return Etudiant::query()
            ->forClasse($exam->CodeNiveau, $exam->CodeMention)
            ->orderBy('NomEtu')
            ->orderBy('PrenomEtu')
            ->get()
            ->map(fn (Etudiant $student): GradeSheetRow => new GradeSheetRow($student, $grades[$student->NumEtu] ?? null));
    }
}
