<?php

declare(strict_types=1);

namespace App\Domain\Results\Queries;

use App\Domain\Results\Data\StudentResult;
use App\Domain\Results\Enums\Decision;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Support\Collection;

/**
 * The grading rules, in one place.
 *
 * The average is SUM(coefficient x grade) / SUM(coefficient) over every exam of the
 * year: a missing grade counts as 0. A student with a missing grade (or with no exam
 * at all) is "incomplete" (rattrapage); otherwise an average below 10 fails.
 */
final class ResultCalculator
{
    public const float PASS_MARK = 10.0;

    /**
     * @param  Collection<int, Examen>  $exams  the year's exams, with their subject loaded
     * @param  Collection<string, float>  $grades  this student's grades, keyed by exam code
     */
    public function calculate(Etudiant $student, Collection $exams, Collection $grades): StudentResult
    {
        $weighted = 0.0;
        $coefficients = 0;
        $graded = 0;

        foreach ($exams as $exam) {
            $coefficient = $exam->matiere === null ? 0 : $exam->matiere->CoeffMatiere;
            $grade = $grades->get($exam->CodeExam);

            $coefficients += $coefficient;
            $weighted += $coefficient * ($grade ?? 0.0);
            $graded += $grade === null ? 0 : 1;
        }

        $average = $coefficients > 0 ? round($weighted / $coefficients, 2) : 0.0;

        return new StudentResult($student, $average, $graded, $exams->count(), $this->decide($average, $graded, $exams->count()));
    }

    private function decide(float $average, int $graded, int $examCount): Decision
    {
        return match (true) {
            $examCount === 0, $graded < $examCount => Decision::Incomplete,
            $average < self::PASS_MARK => Decision::Failed,
            default => Decision::Admitted,
        };
    }
}
