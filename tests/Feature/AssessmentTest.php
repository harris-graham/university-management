<?php

declare(strict_types=1);

use App\Domain\Assessment\Actions\DeleteGrade;
use App\Domain\Assessment\Actions\RecordGrade;
use App\Domain\Assessment\Actions\RescheduleExam;
use App\Domain\Assessment\Actions\ScheduleExam;
use App\Domain\Assessment\Queries\AbsentStudentsQuery;
use App\Domain\Assessment\Queries\GradeSheetQuery;
use App\Livewire\Assessment\ExamIndex;
use App\Livewire\Assessment\GradeSheet;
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
 * @return array{0: Classe, 1: Matiere}
 */
function classWithSubject(string $mention = 'IG'): array
{
    Mention::query()->find($mention) ?? Mention::factory()->create(['CodeMention' => $mention]);
    $classe = Classe::factory()->create(['CodeMention' => $mention]);

    return [$classe, Matiere::factory()->forClasse($classe->CodeNiveau, $mention)->create(['CodeMatiere' => 'MAT1'])];
}

function examFor(Matiere $subject, string $year = '2025-2026'): Examen
{
    AnneeUniv::query()->find($year) ?? AnneeUniv::factory()->create(['AnneeUniv' => $year]);

    return (new ScheduleExam)->handle($subject, $year, '2026-01-15');
}

it('schedules an exam with the legacy code convention', function (): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);

    expect($exam->CodeExam)->toBe($classe->CodeNiveau.'-IG-MAT1_2025-2026')
        ->and($exam->AnneeUniv)->toBe('2025-2026');
});

it('reschedules an exam', function (): void {
    [, $subject] = classWithSubject();
    $exam = examFor($subject);

    (new RescheduleExam)->handle($exam, '2026-02-20');

    expect($exam->refresh()->DateExam->toDateString())->toBe('2026-02-20');
});

it('records, replaces and deletes a grade', function (): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();

    (new RecordGrade)->handle($exam, $student, 12.5);
    (new RecordGrade)->handle($exam, $student, 14.0);

    expect(Controle::query()->count())->toBe(1)
        ->and((float) Controle::query()->sole()->Note)->toBe(14.0);

    (new DeleteGrade)->handle($exam, $student);
    expect(Controle::query()->count())->toBe(0);
});

it('builds the grade sheet and the absent list without expelled students', function (): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);
    $graded = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'ALPHA']);
    $absent = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'BETA']);
    Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'GAMMA'])->delete();
    (new RecordGrade)->handle($exam, $graded, 11.0);

    $sheet = (new GradeSheetQuery)->get($exam);
    expect($sheet->map(fn ($row): ?float => $row->grade)->all())->toBe([11.0, null])
        ->and($sheet->map(fn ($row): int => $row->student->NumEtu)->all())->toBe([$graded->NumEtu, $absent->NumEtu]);

    $absentRows = (new AbsentStudentsQuery(new GradeSheetQuery))->get($exam);
    expect($absentRows)->toHaveCount(1)->and($absentRows->first()?->student->NumEtu)->toBe($absent->NumEtu);
});

it('requires authentication', function (): void {
    get(route('exams.index', ['niveau' => 'L1', 'mention' => 'IG']))->assertRedirect(route('login'));
});

it('schedules and reschedules an exam from the page', function (): void {
    [$classe] = classWithSubject();
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(ExamIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => 'IG']);
    $page->assertSet('year', '2025-2026');

    $page->set('form.subject', 'MAT1')->set('form.date', '2026-01-15');
    $page->call('schedule');
    $page->assertHasNoErrors();
    expect(Examen::query()->count())->toBe(1);

    $code = Examen::query()->sole()->CodeExam;
    $page->call('edit', $code);
    $page->set('form.date', '2026-03-01');
    $page->call('reschedule');
    $page->assertHasNoErrors();
    expect(Examen::query()->sole()->DateExam->toDateString())->toBe('2026-03-01');
});

it('rejects a duplicate, unknown subject, missing date or unknown year', function (): void {
    [$classe, $subject] = classWithSubject();
    $foreign = Matiere::factory()->create(['CodeMatiere' => 'OTHER']);
    examFor($subject);

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(ExamIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => 'IG']);

    $page->set('form.subject', 'MAT1')->set('form.date', '2026-01-15');
    $page->call('schedule');
    $page->assertHasErrors(['form.subject']);

    $page->set('form.subject', $foreign->CodeMatiere);
    $page->call('schedule');
    $page->assertHasErrors(['form.subject']);

    $page->set('form.subject', 'MAT1')->set('form.date', '');
    $page->call('schedule');
    $page->assertHasErrors(['form.date']);

    $page->set('year', '1999-2000')->set('form.date', '2026-01-15');
    $page->call('schedule');
    $page->assertHasErrors(['year']);
});

it('keeps exam writing away from the secretaire and other mentions', function (string $action): void {
    [$classe, $subject] = classWithSubject('IG');
    $exam = examFor($subject);
    $args = $action === 'schedule' ? [] : [$exam->CodeExam];

    Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(ExamIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => 'IG'])
        ->assertOk()
        ->call($action, ...$args)
        ->assertForbidden();
})->with(['schedule', 'edit']);

it('does not let a responsable write in another mention', function (): void {
    [$classe, $subject] = classWithSubject('GB');
    examFor($subject);
    Mention::query()->find('IG') ?? Mention::factory()->create(['CodeMention' => 'IG']);

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(ExamIndex::class, ['niveau' => $classe->CodeNiveau, 'mention' => 'GB'])
        ->call('schedule')
        ->assertForbidden();
});

it('returns 404 for an unknown class or exam', function (): void {
    actingAs(Utilisateur::factory()->scolarite()->create());

    get(route('exams.index', ['niveau' => 'ZZ', 'mention' => 'ZZ']))->assertNotFound();
    get(route('grades.index', ['exam' => 'nope']))->assertNotFound();
});

it('saves, replaces and clears grades from the sheet', function (): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(GradeSheet::class, ['exam' => $exam]);

    $page->set('grades.'.$student->NumEtu, '12,5');
    $page->assertHasNoErrors();
    expect((float) Controle::query()->sole()->Note)->toBe(12.5);

    $page->set('grades.'.$student->NumEtu, '20');
    expect((float) Controle::query()->sole()->Note)->toBe(20.0);

    $page->set('grades.'.$student->NumEtu, '');
    expect(Controle::query()->count())->toBe(0);
});

it('rejects grades outside 0-20 or malformed', function (string $value): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();

    $page = Livewire::actingAs(Utilisateur::factory()->scolarite()->create())->test(GradeSheet::class, ['exam' => $exam]);
    $page->set('grades.'.$student->NumEtu, $value);
    $page->assertHasErrors(['grades.'.$student->NumEtu]);

    expect(Controle::query()->count())->toBe(0);
})->with(['20.5', '-1', 'abc', '12.345']);

it('filters the sheet to absent students', function (): void {
    [$classe, $subject] = classWithSubject();
    $exam = examFor($subject);
    $graded = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'ALPHA']);
    Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'BETA']);
    (new RecordGrade)->handle($exam, $graded, 10);

    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(GradeSheet::class, ['exam' => $exam])
        ->set('onlyAbsent', true)
        ->assertSee('BETA')
        ->assertDontSee('ALPHA');
});

it('cannot grade a student from another class', function (): void {
    [, $subject] = classWithSubject();
    $exam = examFor($subject);
    $outsider = Etudiant::factory()->create();

    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(GradeSheet::class, ['exam' => $exam])
        ->set('grades.'.$outsider->NumEtu, '10')
        ->assertNotFound();

    expect(Controle::query()->count())->toBe(0);
});

it('is read-only for the secretaire but writable for the owning responsable', function (): void {
    [$classe, $subject] = classWithSubject('IG');
    $exam = examFor($subject);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();

    Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(GradeSheet::class, ['exam' => $exam])
        ->assertOk()
        ->set('grades.'.$student->NumEtu, '10')
        ->assertForbidden();
    expect(Controle::query()->count())->toBe(0);

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(GradeSheet::class, ['exam' => $exam])
        ->set('grades.'.$student->NumEtu, '10');
    expect(Controle::query()->count())->toBe(1);
});

it('forbids a responsable from grading another mention', function (): void {
    [$classe, $subject] = classWithSubject('GB');
    $exam = examFor($subject);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'GB')->create();
    Mention::query()->find('IG') ?? Mention::factory()->create(['CodeMention' => 'IG']);

    Livewire::actingAs(Utilisateur::factory()->respMention('IG')->create())
        ->test(GradeSheet::class, ['exam' => $exam])
        ->set('grades.'.$student->NumEtu, '10')
        ->assertForbidden();
});
