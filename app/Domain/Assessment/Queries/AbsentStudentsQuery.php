<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Queries;

use App\Domain\Assessment\Data\GradeSheetRow;
use App\Models\Examen;
use Illuminate\Support\Collection;

/**
 * Students with no grade for an exam (legacy contabs.php).
 */
final readonly class AbsentStudentsQuery
{
    public function __construct(private GradeSheetQuery $gradeSheet) {}

    /**
     * @return Collection<int, GradeSheetRow>
     */
    public function get(Examen $exam): Collection
    {
        return $this->gradeSheet->get($exam)
            ->filter(fn (GradeSheetRow $row): bool => $row->isAbsent())
            ->values();
    }
}
