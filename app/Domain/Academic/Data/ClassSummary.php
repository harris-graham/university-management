<?php

declare(strict_types=1);

namespace App\Domain\Academic\Data;

final readonly class ClassSummary
{
    public function __construct(
        public string $codeNiveau,
        public string $codeMention,
        public string $nomNiveau,
        public string $nomMention,
        public int $studentCount,
    ) {}
}
