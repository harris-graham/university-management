<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Actions;

use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;

final class DeleteGrade
{
    public function handle(Examen $exam, Etudiant $student): void
    {
        Controle::query()
            ->where('CodeExam', $exam->CodeExam)
            ->where('NumEtu', $student->NumEtu)
            ->delete();
    }
}
