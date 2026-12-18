<?php

declare(strict_types=1);

namespace App\Livewire\Assessment;

use App\Domain\Assessment\Actions\DeleteGrade;
use App\Domain\Assessment\Actions\RecordGrade;
use App\Domain\Assessment\Data\GradeSheetRow;
use App\Domain\Assessment\Queries\AbsentStudentsQuery;
use App\Domain\Assessment\Queries\GradeSheetQuery;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class GradeSheet extends Component
{
    public Examen $exam;

    /**
     * Grades typed by the user, keyed by student number.
     *
     * @var array<int, string>
     */
    public array $grades = [];

    public bool $onlyAbsent = false;

    public function mount(Examen $exam, GradeSheetQuery $sheet): void
    {
        $this->authorize('view', $exam);

        $this->exam = $exam;

        foreach ($sheet->get($exam) as $row) {
            $this->grades[$row->student->NumEtu] = $row->grade === null ? '' : (string) $row->grade;
        }
    }

    /**
     * Saves one grade as soon as its field loses focus; an empty field removes the grade.
     */
    public function updatedGrades(string $value, string $studentNumber, RecordGrade $recordGrade, DeleteGrade $deleteGrade): void
    {
        $this->authorize('create', [Controle::class, $this->exam]);

        $student = Etudiant::query()
            ->forClasse($this->exam->CodeNiveau, $this->exam->CodeMention)
            ->findOrFail((int) $studentNumber);

        $normalized = str_replace(',', '.', trim($value));

        if ($normalized === '') {
            $deleteGrade->handle($this->exam, $student);
            $this->resetErrorBag('grades.'.$studentNumber);

            return;
        }

        $this->grades[(int) $studentNumber] = $normalized;

        $this->validate(
            ['grades.'.$studentNumber => ['numeric', 'between:0,20', 'decimal:0,2']],
            attributes: ['grades.'.$studentNumber => __('exams.grade')],
        );

        $recordGrade->handle($this->exam, $student, (float) $normalized);
    }

    public function render(GradeSheetQuery $sheet, AbsentStudentsQuery $absent): View
    {
        /** @var Collection<int, GradeSheetRow> $rows */
        $rows = $this->onlyAbsent ? $absent->get($this->exam) : $sheet->get($this->exam);

        return view('livewire.assessment.grade-sheet', [
            'rows' => $rows,
            'canWrite' => auth()->user()?->can('create', [Controle::class, $this->exam]) ?? false,
        ]);
    }
}
