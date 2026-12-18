<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Actions;

use App\Domain\Enrollment\Data\StudentData;
use App\Models\Etudiant;

final class EnrollStudent
{
    public function handle(StudentData $data, string $codeNiveau, string $codeMention, string $year): Etudiant
    {
        return Etudiant::query()->create([
            ...$data->toAttributes(),
            'DateInscr' => now()->toDateString(),
            'AnneeUniv' => $year,
            'CodeNiveau' => $codeNiveau,
            'CodeMention' => $codeMention,
        ]);
    }
}
