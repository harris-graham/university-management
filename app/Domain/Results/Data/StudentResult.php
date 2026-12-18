<?php

declare(strict_types=1);

namespace App\Domain\Results\Data;

use App\Domain\Results\Enums\Decision;
use App\Models\Etudiant;

final readonly class StudentResult
{
    public function __construct(
        public Etudiant $student,
        public float $average,
        public int $gradedCount,
        public int $examCount,
        public Decision $decision,
    ) {}
}
