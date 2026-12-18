<?php

declare(strict_types=1);

namespace App\Domain\Academic\Actions;

use App\Models\AnneeUniv;

final class OpenAcademicYear
{
    public function handle(string $year): AnneeUniv
    {
        return AnneeUniv::query()->create(['AnneeUniv' => $year]);
    }
}
