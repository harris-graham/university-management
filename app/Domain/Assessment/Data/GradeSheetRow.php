<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Data;

use App\Models\Etudiant;

final readonly class GradeSheetRow
{
    public function __construct(
        public Etudiant $student,
        public ?float $grade,
    ) {}

    public function isAbsent(): bool
    {
        return $this->grade === null;
    }
}
