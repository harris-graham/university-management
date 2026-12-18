<?php

declare(strict_types=1);

namespace App\Domain\Academic\Data;

use Illuminate\Support\Collection;

final readonly class DashboardStats
{
    /**
     * @param  Collection<int, ClassSummary>  $classes
     */
    public function __construct(
        public ?string $year,
        public int $studentCount,
        public int $examCount,
        public int $missingGrades,
        public Collection $classes,
    ) {}
}
