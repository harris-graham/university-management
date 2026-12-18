<?php

declare(strict_types=1);

namespace App\Livewire\Enrollment;

use App\Domain\Enrollment\Actions\UpdateStudent;
use App\Livewire\Forms\StudentForm;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class EditStudentForm extends Component
{
    public StudentForm $form;

    public Etudiant $student;

    public function mount(Etudiant $student): void
    {
        $this->authorize('update', $student);

        $this->student = $student;
        $this->form->fillFrom($student);
    }

    public function save(UpdateStudent $updateStudent): void
    {
        $this->authorize('update', $this->student);

        $this->form->validate();

        $updateStudent->handle($this->student, $this->form->toData());

        session()->flash('status', __('students.updated'));

        $this->redirectRoute('students.index', ['niveau' => $this->student->CodeNiveau, 'mention' => $this->student->CodeMention], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.enrollment.edit-student-form');
    }
}
