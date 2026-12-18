<?php

declare(strict_types=1);

namespace App\Livewire\Assessment;

use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Domain\Assessment\Actions\RescheduleExam;
use App\Domain\Assessment\Actions\ScheduleExam;
use App\Livewire\Forms\ExamForm;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class ExamIndex extends Component
{
    public string $niveau = '';

    public string $mention = '';

    #[Url]
    public string $year = '';

    public ExamForm $form;

    public string $editingExam = '';

    public function mount(string $niveau, string $mention, CurrentAcademicYear $currentYear): void
    {
        Classe::query()->forClasse($niveau, $mention)->firstOrFail();

        $this->niveau = $niveau;
        $this->mention = $mention;
        $this->year = $this->year !== '' ? $this->year : ($currentYear->get() ?? '');

        $this->authorize('viewAny', Examen::class);
    }

    public function schedule(ScheduleExam $scheduleExam): void
    {
        $this->authorize('create', [Examen::class, $this->mention]);

        $this->validate(['year' => ['required', Rule::exists('anneeuniv', 'AnneeUniv')]]);
        $this->form->validate();

        $subject = Matiere::query()->forClasse($this->niveau, $this->mention)->find($this->form->subject);

        if ($subject === null) {
            $this->addError('form.subject', __('exams.unknown_subject'));

            return;
        }

        if (Examen::query()->whereKey($scheduleExam->codeFor($subject, $this->year))->exists()) {
            $this->addError('form.subject', __('exams.already_scheduled'));

            return;
        }

        $scheduleExam->handle($subject, $this->year, $this->form->date);

        $this->form->reset();
        session()->flash('status', __('exams.scheduled'));
    }

    public function edit(string $code): void
    {
        $exam = $this->exam($code);
        $this->authorize('update', $exam);

        $this->editingExam = $exam->CodeExam;
        $this->form->date = $exam->DateExam->toDateString();
    }

    public function reschedule(RescheduleExam $rescheduleExam): void
    {
        $exam = $this->exam($this->editingExam);
        $this->authorize('update', $exam);

        $this->validate(['form.date' => ['required', 'date']]);

        $rescheduleExam->handle($exam, $this->form->date);

        $this->cancel();
        session()->flash('status', __('exams.rescheduled'));
    }

    public function cancel(): void
    {
        $this->editingExam = '';
        $this->form->reset();
        $this->form->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.assessment.exam-index', [
            'exams' => Examen::query()
                ->forClasse($this->niveau, $this->mention)
                ->where('AnneeUniv', $this->year)
                ->with('matiere')
                ->orderBy('DateExam')
                ->get(),
            'subjects' => Matiere::query()->forClasse($this->niveau, $this->mention)->orderBy('NomMatiere')->get(),
            'years' => AnneeUniv::query()->orderByDesc('AnneeUniv')->pluck('AnneeUniv'),
            'canWrite' => auth()->user()?->can('create', [Examen::class, $this->mention]) ?? false,
        ]);
    }

    private function exam(string $code): Examen
    {
        return Examen::query()->forClasse($this->niveau, $this->mention)->findOrFail($code);
    }
}
