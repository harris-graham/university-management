<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Actions;

use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;

/**
 * Creates or replaces a student's grade for an exam (one row per exam and student).
 */
final class RecordGrade
{
    public function handle(Examen $exam, Etudiant $student, float $grade): void
    {
        Controle::query()->upsert(
            [['CodeExam' => $exam->CodeExam, 'NumEtu' => $student->NumEtu, 'Note' => $grade]],
            ['CodeExam', 'NumEtu'],
            ['Note'],
        );
    }
}
