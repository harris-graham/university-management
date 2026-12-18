<?php

declare(strict_types=1);

namespace App\Livewire\Enrollment;

use App\Domain\Enrollment\Actions\ReEnrollStudent;
use App\Domain\Enrollment\Queries\LevelOptions;
use App\Models\AnneeUniv;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class ReEnrollStudentForm extends Component
{
    public Etudiant $student;

    public string $niveau = '';

    public string $year = '';

    public function mount(Etudiant $student): void
    {
        $this->authorize('update', $student);

        $this->student = $student;
        $this->niveau = $student->CodeNiveau;
        $this->year = $student->AnneeUniv ?? '';
    }

    public function save(ReEnrollStudent $reEnrollStudent, LevelOptions $levels): void
    {
        $this->authorize('update', $this->student);

        $this->validate([
            'niveau' => ['required', Rule::in($levels->forReEnrollment($this->student))],
            'year' => ['required', Rule::exists('anneeuniv', 'AnneeUniv')],
        ]);

        $reEnrollStudent->handle($this->student, $this->niveau, $this->year);

        session()->flash('status', __('students.reenrolled'));

        $this->redirectRoute('students.index', ['niveau' => $this->niveau, 'mention' => $this->student->CodeMention], navigate: true);
    }

    public function render(LevelOptions $levels): View
    {
        return view('livewire.enrollment.re-enroll-student-form', [
            'levels' => $levels->forReEnrollment($this->student),
            'years' => AnneeUniv::query()->orderByDesc('AnneeUniv')->pluck('AnneeUniv'),
        ]);
    }
}
