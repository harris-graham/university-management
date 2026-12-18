<?php

declare(strict_types=1);

namespace App\Domain\LegacyImport\Actions;

use App\Domain\Assessment\Actions\BackfillExamYears;
use App\Domain\Identity\Actions\HashLegacyPasswords;
use App\Domain\Identity\Enums\Role;
use App\Domain\LegacyImport\Data\ImportReport;
use App\Domain\LegacyImport\Data\TableImport;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final readonly class ImportLegacyDatabase
{
    private const int CHUNK_SIZE = 500;

    /**
     * Tables in foreign-key order, with the columns that identify a row.
     *
     * @var array<string, non-empty-list<non-empty-string>>
     */
    private const array TABLES = [
        'anneeuniv' => ['AnneeUniv'],
        'niveau' => ['NumNiveau'],
        'mention' => ['CodeMention'],
        'classe' => ['CodeNiveau', 'CodeMention'],
        'matiere' => ['CodeMatiere'],
        'etudiant' => ['NumEtu'],
        'examen' => ['CodeExam'],
        'controle' => ['CodeExam', 'NumEtu'],
        'professeur' => ['IdProf'],
        'enseigner' => ['IdProf', 'CodeMatiere', 'AnneeUniv'],
        'emploi_du_temps' => ['IdSeance'],
        'presence' => ['IdPresence'],
        'utilisateur' => ['IdUGU'],
        'notification' => ['IdNotif'],
        'audit_log' => ['IdLog'],
    ];

    public function __construct(
        private BackfillExamYears $backfillExamYears,
        private HashLegacyPasswords $hashLegacyPasswords,
    ) {}

    /**
     * Copy the legacy database into the current one. Safe to run again: rows are upserted by key.
     */
    public function handle(string $connection, bool $dryRun = false): ImportReport
    {
        if ($dryRun) {
            return new ImportReport($this->countTables($connection), [], true);
        }

        return DB::transaction(function () use ($connection): ImportReport {
            $tables = [];

            foreach (self::TABLES as $table => $keys) {
                $tables[] = $this->copyTable($connection, $table, $keys);
            }

            return new ImportReport($tables, $this->finish(), false);
        });
    }

    /**
     * @return list<TableImport>
     */
    private function countTables(string $connection): array
    {
        $tables = [];

        foreach (array_keys(self::TABLES) as $table) {
            $exists = Schema::connection($connection)->hasTable($table);

            $tables[] = new TableImport(
                $table,
                $exists ? DB::connection($connection)->table($table)->count() : 0,
                0,
                ! $exists,
            );
        }

        return $tables;
    }

    /**
     * @param  non-empty-list<non-empty-string>  $keys
     */
    private function copyTable(string $connection, string $table, array $keys): TableImport
    {
        $source = DB::connection($connection);

        if (! Schema::connection($connection)->hasTable($table)) {
            return new TableImport($table, 0, 0, true);
        }

        $columns = array_values(array_intersect(
            Schema::connection($connection)->getColumnListing($table),
            Schema::getColumnListing($table),
        ));
        $updates = array_values(array_diff($columns, $keys));
        $imported = 0;

        $query = $source->table($table);

        foreach ($keys as $key) {
            $query->orderBy($key);
        }

        $query->chunk(self::CHUNK_SIZE, function ($rows) use ($table, $keys, $columns, $updates, &$imported): void {
            $batch = $rows
                ->map(fn (object $row): array => array_intersect_key((array) $row, array_flip($columns)))
                ->all();

            if ($updates === []) {
                DB::table($table)->insertOrIgnore($batch);
            } else {
                DB::table($table)->upsert($batch, $keys, $updates);
            }

            $imported += count($batch);
        });

        return new TableImport($table, $source->table($table)->count(), $imported, false);
    }

    /**
     * Post-copy fixes; returns the warnings that need a human.
     *
     * @return list<string>
     */
    private function finish(): array
    {
        $this->backfillExamYears->handle();
        $this->hashLegacyPasswords->handle();

        $unscoped = Utilisateur::query()
            ->where('AbrRole', Role::RespMention->value)
            ->whereNull('CodeMention')
            ->count();

        if ($unscoped === 0) {
            return [];
        }

        return ["{$unscoped} responsable(s) de mention have no CodeMention: assign one so they are limited to their mention."];
    }
}
