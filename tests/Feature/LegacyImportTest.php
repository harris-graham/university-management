<?php

declare(strict_types=1);

use App\Domain\LegacyImport\Actions\ImportLegacyDatabase;
use App\Models\Examen;
use App\Models\Utilisateur;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Build a second in-memory database that looks like the old gestion_universite
 * (no soft deletes, no exam year, no user mention) and fill it with a small class.
 */
function legacySource(): void
{
    config(['database.connections.legacy' => [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
        'foreign_key_constraints' => false,
    ]]);
    DB::purge('legacy');

    $schema = Schema::connection('legacy');

    $schema->create('anneeuniv', function (Blueprint $table): void {
        $table->string('AnneeUniv', 9)->primary();
    });
    $schema->create('niveau', function (Blueprint $table): void {
        $table->integer('NumNiveau')->primary();
        $table->string('CodeNiveau', 5);
        $table->string('NomNiveau', 50);
        $table->string('NomCycle', 50);
    });
    $schema->create('mention', function (Blueprint $table): void {
        $table->string('CodeMention', 5)->primary();
        $table->string('NomMention', 100);
    });
    $schema->create('classe', function (Blueprint $table): void {
        $table->string('CodeNiveau', 5);
        $table->string('CodeMention', 5);
        $table->primary(['CodeNiveau', 'CodeMention']);
    });
    $schema->create('matiere', function (Blueprint $table): void {
        $table->string('CodeMatiere', 10)->primary();
        $table->string('NomMatiere', 100);
        $table->integer('CoeffMatiere')->default(1);
        $table->string('CodeNiveau', 5);
        $table->string('CodeMention', 5);
    });
    $schema->create('etudiant', function (Blueprint $table): void {
        $table->increments('NumEtu');
        $table->string('NomEtu', 50);
        $table->string('PrenomEtu', 60);
        $table->string('SexeEtu');
        $table->string('NationEtu', 30)->default('Malagasy');
        $table->string('AnneeUniv', 9)->nullable();
        $table->string('CodeNiveau', 5);
        $table->string('CodeMention', 5);
    });
    $schema->create('examen', function (Blueprint $table): void {
        $table->string('CodeExam', 50)->primary();
        $table->string('CodeNiveau', 5);
        $table->string('CodeMention', 5);
        $table->string('CodeMatiere', 10);
        $table->date('DateExam');
    });
    $schema->create('controle', function (Blueprint $table): void {
        $table->string('CodeExam', 50);
        $table->integer('NumEtu');
        $table->decimal('Note', 5, 2)->nullable();
        $table->primary(['CodeExam', 'NumEtu']);
    });
    $schema->create('utilisateur', function (Blueprint $table): void {
        $table->increments('IdUGU');
        $table->string('NomCGU', 30)->unique();
        $table->string('MdpCGU');
        $table->string('RoleUGU', 50);
        $table->string('AbrRole', 10);
        $table->string('Email', 100)->nullable();
        $table->timestamp('DateCreation')->nullable();
    });

    $legacy = DB::connection('legacy');
    $legacy->table('anneeuniv')->insert([['AnneeUniv' => '2024-2025'], ['AnneeUniv' => '2025-2026']]);
    $legacy->table('niveau')->insert([['NumNiveau' => 1, 'CodeNiveau' => 'L1', 'NomNiveau' => 'Première année Licence', 'NomCycle' => 'Licence']]);
    $legacy->table('mention')->insert([['CodeMention' => 'IG', 'NomMention' => 'Informatique de Gestion']]);
    $legacy->table('classe')->insert([['CodeNiveau' => 'L1', 'CodeMention' => 'IG']]);
    $legacy->table('matiere')->insert([['CodeMatiere' => 'MAT01', 'NomMatiere' => 'Algèbre', 'CoeffMatiere' => 3, 'CodeNiveau' => 'L1', 'CodeMention' => 'IG']]);
    $legacy->table('etudiant')->insert([
        ['NumEtu' => 7, 'NomEtu' => 'Rakoto', 'PrenomEtu' => 'Jean', 'SexeEtu' => 'Masculin', 'NationEtu' => 'Malagasy', 'AnneeUniv' => '2025-2026', 'CodeNiveau' => 'L1', 'CodeMention' => 'IG'],
        ['NumEtu' => 8, 'NomEtu' => 'Rasoa', 'PrenomEtu' => 'Mary', 'SexeEtu' => 'Feminin', 'NationEtu' => 'Malagasy', 'AnneeUniv' => '2025-2026', 'CodeNiveau' => 'L1', 'CodeMention' => 'IG'],
    ]);
    $legacy->table('examen')->insert([['CodeExam' => 'L1-IG-MAT01_2025-2026', 'CodeNiveau' => 'L1', 'CodeMention' => 'IG', 'CodeMatiere' => 'MAT01', 'DateExam' => '2026-01-15']]);
    $legacy->table('controle')->insert([['CodeExam' => 'L1-IG-MAT01_2025-2026', 'NumEtu' => 7, 'Note' => 14.5]]);
    $legacy->table('utilisateur')->insert([
        ['IdUGU' => 1, 'NomCGU' => 'admin', 'MdpCGU' => 'motdepasse', 'RoleUGU' => 'Scolarité', 'AbrRole' => 'CSCO', 'Email' => null, 'DateCreation' => '2025-01-01 08:00:00'],
        ['IdUGU' => 2, 'NomCGU' => 'chef', 'MdpCGU' => 'secret', 'RoleUGU' => 'Responsable de mention', 'AbrRole' => 'RM', 'Email' => null, 'DateCreation' => '2025-01-01 08:00:00'],
    ]);
}

it('copies the legacy rows with their keys', function (): void {
    legacySource();

    expect(Artisan::call('legacy:import'))->toBe(0);

    expect(DB::table('etudiant')->pluck('NomEtu', 'NumEtu')->all())->toBe([7 => 'Rakoto', 8 => 'Rasoa'])
        ->and(DB::table('classe')->count())->toBe(1)
        ->and(DB::table('matiere')->value('NomMatiere'))->toBe('Algèbre')
        ->and(DB::table('controle')->value('Note'))->toEqual(14.5)
        ->and(DB::table('utilisateur')->count())->toBe(2);
});

it('can be run again without duplicating or failing', function (): void {
    legacySource();

    Artisan::call('legacy:import');
    DB::connection('legacy')->table('etudiant')->where('NumEtu', 7)->update(['NomEtu' => 'Rakotoarisoa']);
    expect(Artisan::call('legacy:import'))->toBe(0);

    expect(DB::table('etudiant')->count())->toBe(2)
        ->and(DB::table('controle')->count())->toBe(1)
        ->and(DB::table('anneeuniv')->count())->toBe(2)
        ->and(DB::table('etudiant')->where('NumEtu', 7)->value('NomEtu'))->toBe('Rakotoarisoa');
});

it('fills the exam year from the exam code', function (): void {
    legacySource();

    Artisan::call('legacy:import');

    expect(Examen::query()->findOrFail('L1-IG-MAT01_2025-2026')->AnneeUniv)->toBe('2025-2026');
});

it('hashes plain-text passwords so the old users can log in', function (): void {
    legacySource();

    Artisan::call('legacy:import');

    $admin = Utilisateur::query()->where('NomCGU', 'admin')->firstOrFail();

    expect(Hash::isHashed($admin->MdpCGU))->toBeTrue()
        ->and(Auth::attempt(['NomCGU' => 'admin', 'password' => 'motdepasse']))->toBeTrue();
});

it('warns about responsables de mention without a mention', function (): void {
    legacySource();

    $exit = Artisan::call('legacy:import');

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('1 responsable(s) de mention have no CodeMention');
});

it('writes nothing on a dry run', function (): void {
    legacySource();

    expect(Artisan::call('legacy:import', ['--dry-run' => true]))->toBe(0)
        ->and(Artisan::output())->toContain('Dry run');

    expect(DB::table('etudiant')->count())->toBe(0)
        ->and(DB::table('utilisateur')->count())->toBe(0);
});

it('reports the tables the source does not have', function (): void {
    legacySource();

    $report = resolve(ImportLegacyDatabase::class)->handle('legacy');

    $professeur = collect($report->tables)->firstWhere('table', 'professeur');
    $etudiant = collect($report->tables)->firstWhere('table', 'etudiant');

    expect($professeur?->skipped)->toBeTrue()
        ->and($etudiant?->skipped)->toBeFalse()
        ->and($etudiant?->importedRows)->toBe(2)
        ->and($etudiant?->sourceRows)->toBe(2);
});

it('fails cleanly when the source connection does not exist', function (): void {
    expect(Artisan::call('legacy:import', ['--connection' => 'nope']))->toBe(1)
        ->and(Artisan::output())->toContain('Import failed');
});
