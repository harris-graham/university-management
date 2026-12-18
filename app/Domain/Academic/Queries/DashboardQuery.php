<?php

declare(strict_types=1);

namespace App\Domain\Academic\Queries;

use App\Domain\Academic\Data\ClassSummary;
use App\Domain\Academic\Data\DashboardStats;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Support\Collection;

/**
 * The figures on the home page, optionally limited to one mention.
 */
final readonly class DashboardQuery
{
    public function __construct(
        private CurrentAcademicYear $currentYear,
        private ClassOverviewQuery $overview,
    ) {}

    public function get(?string $codeMention = null): DashboardStats
    {
        $year = $this->currentYear->get();

        $classes = $this->overview->get($year)
            ->when($codeMention !== null, fn ($classes) => $classes->filter(
                fn (ClassSummary $class): bool => $class->codeMention === $codeMention,
            ))
            ->values();

        if ($year === null) {
            return new DashboardStats(null, 0, 0, 0, $classes);
        }

        $exams = Examen::query()
            ->where('AnneeUniv', $year)
            ->when($codeMention !== null, fn ($query) => $query->where('CodeMention', $codeMention))
            ->get(['CodeExam', 'CodeNiveau', 'CodeMention']);

        return new DashboardStats(
            $year,
            $classes->sum(fn (ClassSummary $class): int => $class->studentCount),
            $exams->count(),
            $this->missingGrades($exams),
            $classes,
        );
    }

    /**
     * Every active student of an exam's class should have a grade: count the ones that do not.
     *
     * @param  Collection<int, Examen>  $exams
     */
    private function missingGrades(Collection $exams): int
    {
        if ($exams->isEmpty()) {
            return 0;
        }

        $studentsPerClass = Etudiant::query()
            ->get(['CodeNiveau', 'CodeMention'])
            ->countBy(fn (Etudiant $student): string => $student->CodeNiveau.'|'.$student->CodeMention);

        $expected = $exams->sum(fn (Examen $exam): int => $studentsPerClass[$exam->CodeNiveau.'|'.$exam->CodeMention] ?? 0);

        $graded = Controle::query()
            ->join('etudiant', 'etudiant.NumEtu', '=', 'controle.NumEtu')
            ->whereNull('etudiant.deleted_at')
            ->whereIn('controle.CodeExam', $exams->pluck('CodeExam')->all())
            ->whereNotNull('controle.Note')
            ->count();

        return max(0, $expected - $graded);
    }
}
