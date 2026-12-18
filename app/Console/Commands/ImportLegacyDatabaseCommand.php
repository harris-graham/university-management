<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\LegacyImport\Actions\ImportLegacyDatabase;
use App\Domain\LegacyImport\Data\TableImport;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('legacy:import {--connection=legacy : Database connection holding the legacy data} {--dry-run : Only count the rows to import}')]
#[Description('Copy the legacy gestion_universite database into the application database')]
final class ImportLegacyDatabaseCommand extends Command
{
    public function handle(ImportLegacyDatabase $importLegacyDatabase): int
    {
        $connection = $this->option('connection');
        $connection = is_string($connection) ? $connection : 'legacy';

        try {
            $report = $importLegacyDatabase->handle($connection, (bool) $this->option('dry-run'));
        } catch (Throwable $exception) {
            $this->error("Import failed: {$exception->getMessage()}");

            return self::FAILURE;
        }

        $this->table(
            ['Table', 'Source rows', 'Imported'],
            array_map(
                fn (TableImport $table): array => [
                    $table->table,
                    $table->skipped ? 'missing' : $table->sourceRows,
                    $table->importedRows,
                ],
                $report->tables,
            ),
        );

        foreach ($report->warnings as $warning) {
            $this->warn($warning);
        }

        $this->info($report->dryRun ? 'Dry run: nothing was written.' : 'Import complete.');

        return self::SUCCESS;
    }
}
