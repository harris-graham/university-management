<?php

declare(strict_types=1);

use App\Domain\Results\Data\StudentResult;
use App\Domain\Results\Enums\Decision;
use App\Domain\Results\Queries\ClassResultsQuery;
use App\Domain\Results\Queries\StudentTranscriptQuery;
use App\Livewire\Results\ClassResults;
use App\Livewire\Results\StudentTranscript;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use App\Models\Mention;
use App\Models\Utilisateur;
use Illuminate\Support\Collection;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * A class with one exam per [coefficient] in the given year.
 *
 * @param  list<int>  $coefficients
 * @return array{0: Classe, 1: list<Examen>}
 */
function classWithExams(array $coefficients, string $year = '2025-2026', string $mention = 'IG'): array
{
    Mention::query()->find($mention) ?? Mention::factory()->create(['CodeMention' => $mention]);
    AnneeUniv::query()->find($year) ?? AnneeUniv::factory()->create(['AnneeUniv' => $year]);
    $classe = Classe::factory()->create(['CodeMention' => $mention]);
    $exams = [];

    foreach ($coefficients as $coefficient) {
        $matiere = Matiere::factory()->forClasse($classe->CodeNiveau, $mention)->create(['CoeffMatiere' => $coefficient]);
        $exams[] = Examen::factory()->create([
            'CodeNiveau' => $classe->CodeNiveau,
            'CodeMention' => $mention,
            'CodeMatiere' => $matiere->CodeMatiere,
            'AnneeUniv' => $year,
        ]);
    }

    return [$classe, $exams];
}

function gradeOf(Examen $exam, Etudiant $student, float $grade): void
{
    Controle::query()->create(['CodeExam' => $exam->CodeExam, 'NumEtu' => $student->NumEtu, 'Note' => $grade]);
}

/**
 * @return Collection<int, StudentResult>
 */
function resultsOf(Classe $classe, string $year = '2025-2026'): Collection
{
    return resolve(ClassResultsQuery::class)->get($classe->CodeNiveau, $classe->CodeMention, $year);
}

it('admits a student with an average of exactly 10', function (): void {
    [$classe, [$exam]] = classWithExams([2]);
    gradeOf($exam, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(), 10.0);

    expect(resultsOf($classe)->sole()->decision)->toBe(Decision::Admitted);
});

it('fails a student just under 10', function (): void {
    [$classe, [$exam]] = classWithExams([2]);
    gradeOf($exam, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(), 9.99);

    expect(resultsOf($classe)->sole()->decision)->toBe(Decision::Failed);
});

it('marks a student with a missing grade as incomplete and counts it as 0', function (): void {
    [$classe, [$first, $second]] = classWithExams([1, 1]);
    gradeOf($first, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(), 16.0);

    $result = resultsOf($classe)->sole();

    expect($result->decision)->toBe(Decision::Incomplete)
        ->and($result->average)->toBe(8.0)
        ->and($result->gradedCount)->toBe(1)
        ->and($result->examCount)->toBe(2);
});

it('lists a student with no exam at all as incomplete', function (): void {
    $classe = Classe::factory()->create();
    Etudiant::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create();

    $result = resultsOf($classe, '2025-2026')->sole();

    expect($result->decision)->toBe(Decision::Incomplete)->and($result->average)->toBe(0.0);
});

it('ignores exams of other years and expelled students', function (): void {
    [$classe, [$exam]] = classWithExams([1]);
    AnneeUniv::factory()->create(['AnneeUniv' => '2024-2025']);
    $oldMatiere = Matiere::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    $oldExam = Examen::factory()->create([
        'CodeNiveau' => $classe->CodeNiveau,
        'CodeMention' => 'IG',
        'CodeMatiere' => $oldMatiere->CodeMatiere,
        'AnneeUniv' => '2024-2025',
    ]);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    $expelled = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    gradeOf($exam, $student, 12.0);
    gradeOf($oldExam, $student, 2.0);
    gradeOf($exam, $expelled, 18.0);
    $expelled->delete();

    $result = resultsOf($classe)->sole();

    expect($result->student->NumEtu)->toBe($student->NumEtu)
        ->and($result->average)->toBe(12.0)
        ->and($result->examCount)->toBe(1)
        ->and(resultsOf($classe, '2024-2025')->sole()->examCount)->toBe(1);
});

it('sorts by average descending, then by name', function (): void {
    [$classe, [$exam]] = classWithExams([1]);
    foreach ([['BETA', 14.0], ['ALPHA', 14.0], ['ZETA', 18.0], ['OMEGA', 6.0]] as [$name, $grade]) {
        gradeOf($exam, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => $name]), $grade);
    }

    expect(resultsOf($classe)->map(fn ($row): string => $row->student->NomEtu)->all())
        ->toBe(['ZETA', 'ALPHA', 'BETA', 'OMEGA']);
});

it('builds a transcript with weighted average and absent lines', function (): void {
    [$classe, [$first, $second]] = classWithExams([1, 3]);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    gradeOf($first, $student, 10.0);
    gradeOf($second, $student, 14.0);

    $transcript = resolve(StudentTranscriptQuery::class)->get($student, '2025-2026');

    expect($transcript->lines)->toHaveCount(2)
        ->and($transcript->result->average)->toBe(13.0)
        ->and($transcript->result->decision)->toBe(Decision::Admitted);
});

it('labels each decision in French', function (): void {
    expect(Decision::Admitted->label())->toBe('Admis')
        ->and(Decision::Failed->label())->toBe('Moyenne insuffisante')
        ->and(Decision::Incomplete->label())->toBe('Note incomplète (en rattrapage)');
});

it('requires authentication', function (): void {
    get(route('results.index', ['niveau' => 'L1', 'mention' => 'IG']))->assertRedirect(route('login'));
});

it('shows the class results with the admitted and not-admitted tabs', function (): void {
    [$classe, [$exam]] = classWithExams([1]);
    gradeOf($exam, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'REUSSI']), 15.0);
    gradeOf($exam, Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create(['NomEtu' => 'RATE']), 5.0);

    $page = Livewire::actingAs(Utilisateur::factory()->secretaire()->create())
        ->test(ClassResults::class, ['niveau' => $classe->CodeNiveau, 'mention' => 'IG']);

    $page->assertSet('year', '2025-2026')->assertSee('REUSSI')->assertSee('RATE');

    $page->set('filter', 'admitted');
    $page->assertSee('REUSSI')->assertDontSee('RATE');

    $page->set('filter', 'not_admitted');
    $page->assertSee('RATE')->assertDontSee('REUSSI');
});

it('shows a student transcript', function (): void {
    [$classe, [$exam]] = classWithExams([2]);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    gradeOf($exam, $student, 11.5);

    Livewire::actingAs(Utilisateur::factory()->scolarite()->create())
        ->test(StudentTranscript::class, ['student' => $student])
        ->assertSet('year', '2025-2026')
        ->assertSee('11,50');
});

it('keeps a responsable de mention inside their mention', function (): void {
    [$classe, [$exam]] = classWithExams([1], mention: 'GB');
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'GB')->create();
    Mention::query()->find('IG') ?? Mention::factory()->create(['CodeMention' => 'IG']);

    actingAs(Utilisateur::factory()->respMention('IG')->create());

    get(route('results.index', ['niveau' => $classe->CodeNiveau, 'mention' => 'GB']))->assertForbidden();
    get(route('students.transcript', $student))->assertForbidden();
});

it('returns 404 for an unknown class or an expelled student', function (): void {
    [$classe] = classWithExams([1]);
    $student = Etudiant::factory()->forClasse($classe->CodeNiveau, 'IG')->create();
    $student->delete();
    actingAs(Utilisateur::factory()->scolarite()->create());

    get(route('results.index', ['niveau' => 'ZZ', 'mention' => 'ZZ']))->assertNotFound();
    get(route('students.transcript', ['student' => $student->NumEtu]))->assertNotFound();
});
