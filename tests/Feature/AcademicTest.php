<?php

declare(strict_types=1);

use App\Domain\Academic\Actions\CreateSubject;
use App\Domain\Academic\Actions\DeleteSubject;
use App\Domain\Academic\Actions\OpenAcademicYear;
use App\Domain\Academic\Actions\UpdateSubject;
use App\Domain\Academic\Queries\ClassOverviewQuery;
use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Livewire\Academic\ClassList;
use App\Livewire\Academic\OpenYearForm;
use App\Livewire\Academic\SubjectIndex;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Mention;
use App\Models\Utilisateur;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

function classeInMention(string $mention): Classe
{
    Mention::query()->find($mention) ?? Mention::factory()->create(['CodeMention' => $mention]);

    return Classe::factory()->create(['CodeMention' => $mention]);
}

it('knows the current and the next academic year', function (): void {
    $query = new CurrentAcademicYear;
    expect($query->get())->toBeNull()->and($query->next())->toBeNull();

    AnneeUniv::factory()->create(['AnneeUniv' => '2024-2025']);
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    expect($query->get())->toBe('2025-2026')->and($query->next())->toBe('2026-2027');
});

it('opens an academic year', function (): void {
    (new OpenAcademicYear)->handle('2030-2031');

    expect(AnneeUniv::query()->whereKey('2030-2031')->exists())->toBeTrue();
});

it('creates, updates and deletes a subject', function (): void {
    $classe = Classe::factory()->create();

    $subject = (new CreateSubject)->handle('INF101', 'Algo', 3, $classe->CodeNiveau, $classe->CodeMention);
    expect($subject->CoeffMatiere)->toBe(3);

    (new UpdateSubject)->handle($subject, 'Algorithmique', 5);
    expect($subject->refresh()->NomMatiere)->toBe('Algorithmique')->and($subject->CoeffMatiere)->toBe(5);

    (new DeleteSubject)->handle($subject);
    expect(Matiere::query()->count())->toBe(0);
});

it('counts non-expelled students per class for the given year', function (): void {
    $classe = Classe::factory()->create();
    $year = AnneeUniv::factory()->create();
    $other = AnneeUniv::factory()->create();

    Etudiant::factory()->count(2)->forClasse($classe->CodeNiveau, $classe->CodeMention)->create(['AnneeUniv' => $year->AnneeUniv]);
    Etudiant::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create(['AnneeUniv' => $other->AnneeUniv]);
    Etudiant::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create(['AnneeUniv' => $year->AnneeUniv])->delete();

    $summary = (new ClassOverviewQuery)->get($year->AnneeUniv)
        ->first(fn ($s): bool => $s->codeNiveau === $classe->CodeNiveau && $s->codeMention === $classe->CodeMention);

    expect($summary?->studentCount)->toBe(2);
});

it('requires authentication for academic pages', function (): void {
    get(route('classes.index'))->assertRedirect(route('login'));
    get(route('years.create'))->assertRedirect(route('login'));
});

it('lists the classes for any role', function (): void {
    Classe::factory()->create();

    Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(ClassList::class)
        ->assertOk();
});

it('lets the scolarite open the next year and rejects invalid ones', function (): void {
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(OpenYearForm::class);
    $page->assertSet('form.year', '2026-2027');

    foreach (['2030-2031', 'abcd', '2025-2026'] as $invalid) {
        $page->set('form.year', $invalid);
        $page->call('save');
        $page->assertHasErrors(['form.year']);
    }

    $page->set('form.year', '2026-2027');
    $page->call('save');
    $page->assertHasNoErrors();

    expect(AnneeUniv::query()->whereKey('2026-2027')->exists())->toBeTrue();
});

it('accepts any well-formed first academic year', function (): void {
    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(OpenYearForm::class)
        ->set('form.year', '2023-2024')->call('save')->assertHasNoErrors();
});

it('forbids opening a year to other roles', function (): void {
    actingAs(Utilisateur::factory()->secretaire()->create());
    get(route('years.create'))->assertForbidden();

    actingAs(Utilisateur::factory()->respMention(classeInMention('IG')->CodeMention)->create());
    get(route('years.create'))->assertForbidden();
});

it('manages subjects as scolarite', function (): void {
    $classe = Classe::factory()->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(SubjectIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => $classe->CodeMention]);

    $page->call('create');
    $page->set('form.code', 'INF1')->set('form.name', 'Algo')->set('form.coefficient', 4);
    $page->call('save');
    $page->assertHasNoErrors();

    $page->call('edit', 'INF1');
    $page->assertSet('form.name', 'Algo');
    $page->set('form.name', 'Algorithmique');
    $page->call('save');
    $page->assertHasNoErrors();
    expect(Matiere::query()->findOrFail('INF1')->NomMatiere)->toBe('Algorithmique');

    $page->call('delete', 'INF1');
    expect(Matiere::query()->count())->toBe(0);
});

it('validates the subject form', function (): void {
    $classe = Classe::factory()->create();
    Matiere::factory()->create(['CodeMatiere' => 'DUP']);

    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(SubjectIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => $classe->CodeMention])
        ->call('create')
        ->set('form.code', 'DUP')->set('form.name', '')->set('form.coefficient', 10)
        ->call('save')
        ->assertHasErrors(['form.code', 'form.name', 'form.coefficient']);

    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(SubjectIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => $classe->CodeMention])
        ->call('create')
        ->set('form.code', 'X1')->set('form.name', 'Ok')->set('form.coefficient', 0)
        ->call('save')
        ->assertHasErrors(['form.coefficient']);
});

it('returns 404 for an unknown class', function (): void {
    actingAs(Utilisateur::factory()->scolarite()->create());

    get(route('subjects.index', ['niveau' => 'ZZ', 'mention' => 'ZZ']))->assertNotFound();
});

it('keeps the secretaire read-only on subjects', function (string $action): void {
    $classe = Classe::factory()->create();
    $subject = Matiere::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create();
    $args = $action === 'create' ? [] : [$subject->CodeMatiere];

    Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(SubjectIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => $classe->CodeMention])
        ->assertOk()
        ->call($action, ...$args)
        ->assertForbidden();

    expect(Matiere::query()->count())->toBe(1);
})->with(['create', 'edit', 'delete']);

it('restricts a responsable de mention to their own mention', function (string $action): void {
    classeInMention('IG');
    $foreign = classeInMention('GB');
    $foreignSubject = Matiere::factory()->forClasse($foreign->CodeNiveau, 'GB')->create();
    $args = $action === 'create' ? [] : [$foreignSubject->CodeMatiere];

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(SubjectIndex::class, ['niveau' => $foreign->CodeNiveau, 'mention' => 'GB'])
        ->call($action, ...$args)
        ->assertForbidden();
})->with(['create', 'edit', 'delete']);

it('lets a responsable de mention write in their own mention', function (): void {
    $own = classeInMention('IG');

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(SubjectIndex::class, ['niveau' => $own->CodeNiveau, 'mention' => 'IG'])
        ->call('create')
        ->set('form.code', 'IG1')->set('form.name', 'Algo')->set('form.coefficient', 2)
        ->call('save')->assertHasNoErrors();

    expect(Matiere::query()->whereKey('IG1')->exists())->toBeTrue();
});
