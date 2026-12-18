<?php

declare(strict_types=1);

namespace App\Domain\LegacyImport\Data;

final readonly class TableImport
{
    public function __construct(
        public string $table,
        public int $sourceRows,
        public int $importedRows,
        public bool $skipped,
    ) {}
}
