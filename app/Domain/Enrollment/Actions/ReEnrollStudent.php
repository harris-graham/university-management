<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Actions;

use App\Models\Etudiant;

/**
 * Re-enrolment keeps the legacy model: the student row is updated in place.
 */
final class ReEnrollStudent
{
    public function handle(Etudiant $student, string $codeNiveau, string $year): Etudiant
    {
        $student->update([
            'DateInscr' => now()->toDateString(),
            'AnneeUniv' => $year,
            'CodeNiveau' => $codeNiveau,
        ]);

        return $student;
    }
}
