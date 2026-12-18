<?php

declare(strict_types=1);

namespace App\Domain\Results\Queries;

use App\Domain\Results\Data\StudentResult;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Support\Collection;

/**
 * Results of every active student of a class for one academic year, best average first.
 * Replaces legacy resultat.php, resadmis.php and resnonadmis.php.
 */
final readonly class ClassResultsQuery
{
    public function __construct(private ResultCalculator $calculator) {}

    /**
     * @return Collection<int, StudentResult>
     */
    public function get(string $codeNiveau, string $codeMention, string $year): Collection
    {
        $exams = Examen::query()
            ->forClasse($codeNiveau, $codeMention)
            ->where('AnneeUniv', $year)
            ->with('matiere')
            ->get();

        /** @var array<int, array<string, float>> $gradesByStudent */
        $gradesByStudent = [];

        $controles = Controle::query()
            ->whereIn('CodeExam', $exams->modelKeys())
            ->whereNotNull('Note')
            ->get(['CodeExam', 'NumEtu', 'Note']);

        foreach ($controles as $controle) {
            $gradesByStudent[(int) $controle->NumEtu][$controle->CodeExam] = (float) $controle->Note;
        }

        return Etudiant::query()
            ->forClasse($codeNiveau, $codeMention)
            ->get()
            ->map(fn (Etudiant $student): StudentResult => $this->calculator->calculate(
                $student,
                $exams,
                collect($gradesByStudent[$student->NumEtu] ?? []),
            ))
            ->sortBy([
                fn (StudentResult $a, StudentResult $b): int => $b->average <=> $a->average,
                fn (StudentResult $a, StudentResult $b): int => $a->student->NomEtu <=> $b->student->NomEtu,
            ])
            ->values();
    }
}
