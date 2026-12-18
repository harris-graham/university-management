<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Actions;

use App\Models\AnneeUniv;
use App\Models\Examen;

final class BackfillExamYears
{
    /**
     * Legacy exam codes look like "L1-IG-MAT01_2024-2025": the year is the suffix after "_".
     * Fills the missing exam years from that suffix when the year exists.
     *
     * @return int number of exams updated
     */
    public function handle(): int
    {
        $updated = 0;

        foreach (AnneeUniv::query()->pluck('AnneeUniv') as $year) {
            if (! is_string($year)) {
                continue;
            }

            $updated += Examen::query()
                ->whereNull('AnneeUniv')
                ->where('CodeExam', 'like', '%_'.$year)
                ->update(['AnneeUniv' => $year]);
        }

        return $updated;
    }
}
