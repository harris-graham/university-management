<?php

declare(strict_types=1);

namespace App\Domain\LegacyImport\Data;

final readonly class ImportReport
{
    /**
     * @param  list<TableImport>  $tables
     * @param  list<string>  $warnings
     */
    public function __construct(
        public array $tables,
        public array $warnings,
        public bool $dryRun,
    ) {}
}
