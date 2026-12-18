<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Actions;

use App\Models\Examen;
use App\Models\Matiere;

final class ScheduleExam
{
    /**
     * The legacy exam code convention: "{niveau}-{mention}-{matiere}_{annee}".
     */
    public function codeFor(Matiere $subject, string $year): string
    {
        return $subject->CodeNiveau.'-'.$subject->CodeMention.'-'.$subject->CodeMatiere.'_'.$year;
    }

    public function handle(Matiere $subject, string $year, string $date): Examen
    {
        return Examen::query()->create([
            'CodeExam' => $this->codeFor($subject, $year),
            'CodeNiveau' => $subject->CodeNiveau,
            'CodeMention' => $subject->CodeMention,
            'CodeMatiere' => $subject->CodeMatiere,
            'DateExam' => $date,
            'AnneeUniv' => $year,
        ]);
    }
}
