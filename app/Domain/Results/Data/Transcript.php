<?php

declare(strict_types=1);

namespace App\Domain\Results\Data;

use Illuminate\Support\Collection;

final readonly class Transcript
{
    /**
     * @param  Collection<int, TranscriptLine>  $lines
     */
    public function __construct(
        public Collection $lines,
        public StudentResult $result,
    ) {}
}
