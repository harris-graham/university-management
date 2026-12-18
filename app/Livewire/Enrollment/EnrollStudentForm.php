<?php

declare(strict_types=1);

namespace App\Livewire\Enrollment;

use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Domain\Enrollment\Actions\EnrollStudent;
use App\Domain\Enrollment\Queries\LevelOptions;
use App\Livewire\Forms\StudentForm;
use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Mention;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class EnrollStudentForm extends Component
{
    public StudentForm $form;

    #[Url]
    public string $niveau = '';

    #[Url]
    public string $mention = '';

    public function mount(): void
    {
        $this->authorize('create', Etudiant::class);
    }

    public function save(EnrollStudent $enrollStudent, CurrentAcademicYear $currentYear, LevelOptions $levels): void
    {
        $this->authorize('create', Etudiant::class);

        $year = $currentYear->get();

        $this->validate([
            'niveau' => ['required', Rule::in($levels->forEnrollment())],
            'mention' => ['required', Rule::exists('mention', 'CodeMention')],
        ]);
        $this->form->validate();

        if ($year === null || ! Classe::query()->forClasse($this->niveau, $this->mention)->exists()) {
            $this->addError('niveau', __('students.no_class_or_year'));

            return;
        }

        $enrollStudent->handle($this->form->toData(), $this->niveau, $this->mention, $year);

        session()->flash('status', __('students.enrolled'));

        $this->redirectRoute('students.index', ['niveau' => $this->niveau, 'mention' => $this->mention], navigate: true);
    }

    public function render(LevelOptions $levels): View
    {
        return view('livewire.enrollment.enroll-student-form', [
            'levels' => $levels->forEnrollment(),
            'mentions' => Mention::query()->orderBy('CodeMention')->get(),
        ]);
    }
}
