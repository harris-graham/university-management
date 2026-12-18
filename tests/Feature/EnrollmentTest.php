<?php

declare(strict_types=1);

use App\Domain\Enrollment\Actions\EnrollStudent;
use App\Domain\Enrollment\Actions\ExpelStudent;
use App\Domain\Enrollment\Actions\ReEnrollStudent;
use App\Domain\Enrollment\Actions\RestoreStudent;
use App\Domain\Enrollment\Actions\UpdateStudent;
use App\Domain\Enrollment\Data\StudentData;
use App\Domain\Enrollment\Enums\Nationalite;
use App\Domain\Enrollment\Enums\Sexe;
use App\Domain\Enrollment\Queries\LevelOptions;
use App\Domain\Enrollment\Queries\StudentListQuery;
use App\Livewire\Enrollment\EditStudentForm;
use App\Livewire\Enrollment\EnrollStudentForm;
use App\Livewire\Enrollment\ReEnrollStudentForm;
use App\Livewire\Enrollment\StudentIndex;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Mention;
use App\Models\Niveau;
use App\Models\Utilisateur;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * @param  array<string, string|null>  $overrides
 */
function studentData(array $overrides = []): StudentData
{
    return new StudentData(
        lastName: $overrides['lastName'] ?? 'RAKOTO',
        firstName: $overrides['firstName'] ?? 'Jean',
        birthDate: '2001-05-04',
        nationalId: $overrides['nationalId'] ?? '101234567890',
        sex: Sexe::Masculin,
        nationality: Nationalite::Malagasy,
        phone: '0341234567',
        address: 'Antananarivo',
        email: 'jean@example.com',
    );
}

/**
 * Levels L1..M2 (NumNiveau 1..5) with a class for the given mention.
 *
 * @return array<string, Classe>
 */
function universityFor(string $mention = 'IG'): array
{
    $mentionModel = Mention::query()->find($mention) ?? Mention::factory()->create(['CodeMention' => $mention]);
    $classes = [];

    foreach ([1 => 'L1', 2 => 'L2', 3 => 'L3', 4 => 'M1', 5 => 'M2'] as $num => $code) {
        Niveau::query()->find($num) ?? Niveau::factory()->create(['NumNiveau' => $num, 'CodeNiveau' => $code]);
        $classes[$code] = Classe::query()->forClasse($code, $mentionModel->CodeMention)->first()
            ?? Classe::factory()->create(['CodeNiveau' => $code, 'CodeMention' => $mentionModel->CodeMention]);
    }

    return $classes;
}

/**
 * @param  Testable<Component>  $page
 * @param  array<string, string>  $overrides
 */
function fillStudentForm(Testable $page, array $overrides = []): void
{
    $values = [
        'lastName' => "N'GUYEN-RAKOTO",
        'firstName' => 'Marie Claire',
        'birthDate' => '2002-03-01',
        'nationalId' => '123456789012',
        'sex' => 'Feminin',
        'nationality' => 'Malagasy',
        'phone' => '+261 34 12 345 67',
        'address' => 'Lot 1',
        'email' => 'marie@example.com',
        ...$overrides,
    ];

    foreach ($values as $field => $value) {
        $page->set('form.'.$field, $value);
    }
}

it('enrols, updates, expels and restores a student through the actions', function (): void {
    universityFor();
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    $student = (new EnrollStudent)->handle(studentData(), 'L1', 'IG', '2025-2026');
    expect($student->AnneeUniv)->toBe('2025-2026');
    expect($student->DateInscr?->isToday())->toBeTrue();

    (new UpdateStudent)->handle($student, studentData(['lastName' => 'RABE']));
    expect($student->refresh()->NomEtu)->toBe('RABE');

    (new ExpelStudent)->handle($student);
    expect(Etudiant::query()->count())->toBe(0)->and(Etudiant::withTrashed()->count())->toBe(1);

    (new RestoreStudent)->handle($student);
    expect(Etudiant::query()->count())->toBe(1);
});

it('re-enrols a student in place', function (): void {
    universityFor();
    AnneeUniv::factory()->create(['AnneeUniv' => '2026-2027']);
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    (new ReEnrollStudent)->handle($student, 'L2', '2026-2027');

    expect($student->refresh()->CodeNiveau)->toBe('L2')->and($student->AnneeUniv)->toBe('2026-2027')
        ->and(Etudiant::query()->count())->toBe(1);
});

it('keeps grades when a student is expelled', function (): void {
    $controle = Controle::factory()->create();
    $student = Etudiant::query()->findOrFail($controle->NumEtu);

    (new ExpelStudent)->handle($student);

    expect(Controle::query()->where('NumEtu', $student->NumEtu)->exists())->toBeTrue();
});

it('offers L1 and M1 for enrolment and the same or next level for re-enrolment', function (): void {
    universityFor();
    $levels = new LevelOptions;

    expect($levels->forEnrollment())->toBe(['L1', 'M1']);

    $l1 = Etudiant::factory()->forClasse('L1', 'IG')->create();
    $m2 = Etudiant::factory()->forClasse('M2', 'IG')->create();

    expect($levels->forReEnrollment($l1))->toBe(['L1', 'L2'])
        ->and($levels->forReEnrollment($m2))->toBe(['M2']);
});

it('lists a class with search, year filter and expelled toggle', function (): void {
    universityFor();
    AnneeUniv::factory()->create(['AnneeUniv' => '2024-2025']);
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    Etudiant::factory()->forClasse('L1', 'IG')->create(['NomEtu' => 'ALPHA', 'AnneeUniv' => '2025-2026']);
    Etudiant::factory()->forClasse('L1', 'IG')->create(['NomEtu' => 'BETA', 'AnneeUniv' => '2024-2025']);
    Etudiant::factory()->forClasse('L1', 'IG')->create(['NomEtu' => 'GAMMA', 'AnneeUniv' => '2025-2026'])->delete();
    Etudiant::factory()->forClasse('L2', 'IG')->create(['NomEtu' => 'OTHERCLASS']);

    $query = new StudentListQuery;

    expect($query->paginate('L1', 'IG')->pluck('NomEtu')->all())->toBe(['ALPHA', 'BETA'])
        ->and($query->paginate('L1', 'IG', '2025-2026')->pluck('NomEtu')->all())->toBe(['ALPHA'])
        ->and($query->paginate('L1', 'IG', search: 'bet')->pluck('NomEtu')->all())->toBe(['BETA'])
        ->and($query->paginate('L1', 'IG', includeExpelled: true)->pluck('NomEtu')->all())->toBe(['ALPHA', 'BETA', 'GAMMA']);
});

it('requires authentication for enrolment pages', function (): void {
    get(route('students.enroll'))->assertRedirect(route('login'));
});

it('enrols a student from the form', function (): void {
    universityFor();
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    $page = Livewire::actingAs(Utilisateur::factory()->secretaire()->create())->test(EnrollStudentForm::class);
    fillStudentForm($page);
    $page->set('niveau', 'L1')->set('mention', 'IG');
    $page->call('save');
    $page->assertHasNoErrors();

    $student = Etudiant::query()->sole();
    expect($student->NomEtu)->toBe("N'GUYEN-RAKOTO")->and($student->AnneeUniv)->toBe('2025-2026')
        ->and($student->CodeNiveau)->toBe('L1');
});

it('rejects enrolment into a non-entry level', function (): void {
    universityFor();
    AnneeUniv::factory()->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(EnrollStudentForm::class);
    fillStudentForm($page);
    $page->set('niveau', 'L2')->set('mention', 'IG');
    $page->call('save');
    $page->assertHasErrors(['niveau']);

    expect(Etudiant::query()->count())->toBe(0);
});

it('refuses to enrol when no academic year is open', function (): void {
    universityFor();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(EnrollStudentForm::class);
    fillStudentForm($page);
    $page->set('niveau', 'L1')->set('mention', 'IG');
    $page->call('save');
    $page->assertHasErrors(['niveau']);
});

it('validates the student form fields', function (string $field, string $value): void {
    universityFor();
    AnneeUniv::factory()->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(EnrollStudentForm::class);
    fillStudentForm($page, [$field => $value]);
    $page->set('niveau', 'L1')->set('mention', 'IG');
    $page->call('save');
    $page->assertHasErrors(['form.'.$field]);

    expect(Etudiant::query()->count())->toBe(0);
})->with([
    'digits in last name' => ['lastName', 'RAKOTO2'],
    'empty last name' => ['lastName', ''],
    'long first name' => ['firstName', str_repeat('a', 61)],
    'future birth date' => ['birthDate', '2999-01-01'],
    'short cin' => ['nationalId', '12345'],
    'letters in cin' => ['nationalId', '12345678901a'],
    'letters in phone' => ['phone', '03412abc'],
    'long phone' => ['phone', str_repeat('1', 21)],
    'bad email' => ['email', 'not-an-email'],
    'bad sex' => ['sex', 'Autre'],
    'bad nationality' => ['nationality', 'Martienne'],
    'long address' => ['address', str_repeat('a', 101)],
]);

it('rejects a duplicate national id but lets a student keep their own', function (): void {
    universityFor();
    AnneeUniv::factory()->create();
    Etudiant::factory()->forClasse('L1', 'IG')->create(['CinEtu' => '123456789012']);
    $mine = Etudiant::factory()->forClasse('L1', 'IG')->create(['CinEtu' => '999999999999']);

    $enroll = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(EnrollStudentForm::class);
    fillStudentForm($enroll);
    $enroll->set('niveau', 'L1')->set('mention', 'IG');
    $enroll->call('save');
    $enroll->assertHasErrors(['form.nationalId']);

    $edit = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(EditStudentForm::class, ['student' => $mine]);
    $edit->call('save');
    $edit->assertHasNoErrors();
});

it('edits a student', function (): void {
    universityFor();
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->secretaire()->create())->test(EditStudentForm::class, ['student' => $student]);
    $page->assertSet('form.lastName', $student->NomEtu);
    $page->set('form.lastName', 'NOUVEAU');
    $page->call('save');
    $page->assertHasNoErrors();

    expect($student->refresh()->NomEtu)->toBe('NOUVEAU');
});

it('re-enrols from the form and rejects a skipped level', function (): void {
    universityFor();
    AnneeUniv::factory()->create(['AnneeUniv' => '2026-2027']);
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(ReEnrollStudentForm::class, ['student' => $student]);
    $page->set('niveau', 'L3')->set('year', '2026-2027');
    $page->call('save');
    $page->assertHasErrors(['niveau']);

    $page->set('niveau', 'L2');
    $page->call('save');
    $page->assertHasNoErrors();

    expect($student->refresh()->CodeNiveau)->toBe('L2')->and($student->AnneeUniv)->toBe('2026-2027');
});

it('rejects an unknown year on re-enrolment', function (): void {
    universityFor();
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(ReEnrollStudentForm::class, ['student' => $student]);
    $page->set('year', '1999-2000');
    $page->call('save');
    $page->assertHasErrors(['year']);
});

it('expels and restores from the class list', function (): void {
    universityFor();
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(StudentIndex::class, ['niveau' => 'L1', 'mention' => 'IG']);

    $page->call('expel', $student->NumEtu);
    expect(Etudiant::query()->count())->toBe(0);

    $page->call('restore', $student->NumEtu);
    expect(Etudiant::query()->count())->toBe(1);
});

it('searches the class list', function (): void {
    universityFor();
    Etudiant::factory()->forClasse('L1', 'IG')->create(['NomEtu' => 'ALPHA']);
    Etudiant::factory()->forClasse('L1', 'IG')->create(['NomEtu' => 'BETA']);

    Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(StudentIndex::class, ['niveau' => 'L1', 'mention' => 'IG'])
        ->set('search', 'alp')
        ->assertSee('ALPHA')
        ->assertDontSee('BETA');
});

it('returns 404 for an unknown class or an expelled student', function (): void {
    universityFor();
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();
    $student->delete();
    actingAs(Utilisateur::factory()->scolarite()->create());

    get(route('students.index', ['niveau' => 'ZZ', 'mention' => 'ZZ']))->assertNotFound();
    get(route('students.edit', ['student' => $student->NumEtu]))->assertNotFound();
});

it('keeps a responsable de mention read-only and inside their mention', function (): void {
    universityFor('IG');
    universityFor('GB');
    $own = Etudiant::factory()->forClasse('L1', 'IG')->create();
    $rm = Utilisateur::factory()->respMention('IG')->create();

    Livewire::actingAs($rm)->test(StudentIndex::class, ['niveau' => 'L1', 'mention' => 'IG'])->assertOk();

    actingAs($rm);
    get(route('students.index', ['niveau' => 'L1', 'mention' => 'GB']))->assertForbidden();
    get(route('students.enroll'))->assertForbidden();
    get(route('students.edit', $own))->assertForbidden();
    get(route('students.reenroll', $own))->assertForbidden();
});

it('forbids a responsable de mention from expelling', function (): void {
    universityFor('IG');
    $student = Etudiant::factory()->forClasse('L1', 'IG')->create();

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(StudentIndex::class, ['niveau' => 'L1', 'mention' => 'IG'])
        ->call('expel', $student->NumEtu)
        ->assertForbidden();

    expect(Etudiant::query()->count())->toBe(1);
});
