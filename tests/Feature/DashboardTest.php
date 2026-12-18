<?php

declare(strict_types=1);

use App\Domain\Academic\Data\ClassSummary;
use App\Domain\Academic\Data\DashboardStats;
use App\Domain\Academic\Queries\DashboardQuery;
use App\Livewire\Dashboard;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use App\Models\Mention;
use App\Models\Utilisateur;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * A class of two students with one exam this year, graded for one of them.
 */
function dashboardClass(string $mention, string $year): Classe
{
    Mention::query()->find($mention) ?? Mention::factory()->create(['CodeMention' => $mention]);
    $classe = Classe::factory()->create(['CodeMention' => $mention]);

    $students = Etudiant::factory()->count(2)->forClasse($classe->CodeNiveau, $classe->CodeMention)->create(['AnneeUniv' => $year]);
    $subject = Matiere::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create();
    $exam = Examen::factory()->create([
        'CodeNiveau' => $classe->CodeNiveau,
        'CodeMention' => $classe->CodeMention,
        'CodeMatiere' => $subject->CodeMatiere,
        'AnneeUniv' => $year,
    ]);

    Controle::query()->create(['CodeExam' => $exam->CodeExam, 'NumEtu' => $students->first()?->NumEtu, 'Note' => 12]);

    return $classe;
}

function dashboardUser(string $role): Utilisateur
{
    return match ($role) {
        'scolarite' => Utilisateur::factory()->scolarite()->create(),
        'secretaire' => Utilisateur::factory()->secretaire()->create(),
        default => Utilisateur::factory()->respMention('IG')->create(),
    };
}

it('sends guests to the login page', function (): void {
    get(route('dashboard'))->assertRedirect(route('login'));
});

it('renders for every role', function (string $role): void {
    $user = dashboardUser($role);

    actingAs($user);
    get(route('dashboard'))->assertOk()->assertSee(__('app.welcome', ['name' => $user->NomCGU]));
})->with(['scolarite', 'secretaire']);

it('renders for a responsable de mention', function (): void {
    Mention::factory()->create(['CodeMention' => 'IG']);

    actingAs(Utilisateur::factory()->respMention('IG')->create());
    get(route('dashboard'))->assertOk();
});

it('counts classes, students, exams and missing grades for the current year', function (): void {
    $year = AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026'])->AnneeUniv;
    $classe = dashboardClass('IG', $year);

    $stats = resolve(DashboardQuery::class)->get();

    expect($stats->year)->toBe('2025-2026')
        ->and($stats->studentCount)->toBe(2)
        ->and($stats->examCount)->toBe(1)
        ->and($stats->missingGrades)->toBe(1)
        ->and($stats->classes->pluck('codeNiveau')->all())->toContain($classe->CodeNiveau);
});

it('does not count expelled students as missing a grade', function (): void {
    $year = AnneeUniv::factory()->create()->AnneeUniv;
    $classe = dashboardClass('IG', $year);

    Etudiant::query()
        ->where('CodeNiveau', $classe->CodeNiveau)
        ->where('CodeMention', $classe->CodeMention)
        ->whereDoesntHave('controles')
        ->firstOrFail()
        ->delete();

    expect(resolve(DashboardQuery::class)->get()->missingGrades)->toBe(0);
});

it('ignores exams of other years', function (): void {
    AnneeUniv::factory()->create(['AnneeUniv' => '2024-2025']);
    dashboardClass('IG', '2024-2025');
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    $stats = resolve(DashboardQuery::class)->get();

    expect($stats->examCount)->toBe(0)->and($stats->missingGrades)->toBe(0)->and($stats->studentCount)->toBe(0);
});

it('has empty figures before any year is opened', function (): void {
    $stats = resolve(DashboardQuery::class)->get();

    expect($stats->year)->toBeNull()->and($stats->studentCount)->toBe(0)->and($stats->examCount)->toBe(0);
});

it('limits a responsable de mention to their own mention', function (): void {
    $year = AnneeUniv::factory()->create()->AnneeUniv;
    dashboardClass('IG', $year);
    dashboardClass('GB', $year);

    $all = resolve(DashboardQuery::class)->get();
    $scoped = resolve(DashboardQuery::class)->get('IG');

    expect($all->classes->pluck('codeMention')->unique()->sort()->values()->all())->toContain('GB', 'IG')
        ->and($all->examCount)->toBe(2)
        ->and($scoped->classes)->not->toBeEmpty()
        ->and($scoped->classes->every(fn (ClassSummary $class): bool => $class->codeMention === 'IG'))->toBeTrue()
        ->and($scoped->studentCount)->toBe(2)
        ->and($scoped->examCount)->toBe(1);
});

it('only shows a responsable de mention the classes of their mention', function (): void {
    $year = AnneeUniv::factory()->create()->AnneeUniv;
    dashboardClass('IG', $year);
    dashboardClass('GB', $year);

    actingAs(Utilisateur::factory()->respMention('IG')->create());

    Livewire::test(Dashboard::class)
        ->assertViewHas('stats', fn (DashboardStats $stats): bool => $stats->classes->isNotEmpty()
            && $stats->classes->every(fn (ClassSummary $class): bool => $class->codeMention === 'IG'));
});

it('shows the quick actions each role is allowed to use', function (string $role, bool $enroll, bool $openYear): void {
    Mention::factory()->create(['CodeMention' => 'IG']);

    actingAs(dashboardUser($role));
    $page = Livewire::test(Dashboard::class);

    $enroll ? $page->assertSee(__('dashboard.enroll')) : $page->assertDontSee(__('dashboard.enroll'));
    $openYear ? $page->assertSee(__('dashboard.open_year')) : $page->assertDontSee(__('dashboard.open_year'));
})->with([
    'scolarite' => ['scolarite', true, true],
    'secretaire' => ['secretaire', true, false],
    'respMention' => ['respMention', false, false],
]);
