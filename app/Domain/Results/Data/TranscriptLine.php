<?php

declare(strict_types=1);

namespace App\Domain\Results\Data;

final readonly class TranscriptLine
{
    public function __construct(
        public string $subject,
        public int $coefficient,
        public string $date,
        public ?float $grade,
    ) {}
}
