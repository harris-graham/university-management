<?php

declare(strict_types=1);

namespace App\Livewire\Academic;

use App\Domain\Academic\Actions\CreateSubject;
use App\Domain\Academic\Actions\DeleteSubject;
use App\Domain\Academic\Actions\UpdateSubject;
use App\Livewire\Forms\SubjectForm;
use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class SubjectIndex extends Component
{
    public string $niveau = '';

    public string $mention = '';

    public SubjectForm $form;

    public bool $showForm = false;

    public function mount(string $niveau, string $mention): void
    {
        Classe::query()->forClasse($niveau, $mention)->firstOrFail();

        $this->niveau = $niveau;
        $this->mention = $mention;

        $this->authorize('viewAny', Matiere::class);
    }

    public function create(): void
    {
        $this->authorize('create', [Matiere::class, $this->mention]);

        $this->form->reset();
        $this->form->resetValidation();
        $this->form->editing = false;
        $this->showForm = true;
    }

    public function edit(string $code): void
    {
        $subject = $this->subject($code);
        $this->authorize('update', $subject);

        $this->form->resetValidation();
        $this->form->editing = true;
        $this->form->code = $subject->CodeMatiere;
        $this->form->name = $subject->NomMatiere;
        $this->form->coefficient = $subject->CoeffMatiere;
        $this->showForm = true;
    }

    public function save(CreateSubject $createSubject, UpdateSubject $updateSubject): void
    {
        if ($this->form->editing) {
            $subject = $this->subject($this->form->code);
            $this->authorize('update', $subject);
            $this->form->validate();
            $updateSubject->handle($subject, $this->form->name, $this->form->coefficient);
        } else {
            $this->authorize('create', [Matiere::class, $this->mention]);
            $this->form->validate();
            $createSubject->handle($this->form->code, $this->form->name, $this->form->coefficient, $this->niveau, $this->mention);
        }

        $this->cancel();
        session()->flash('status', __('subjects.saved'));
    }

    public function cancel(): void
    {
        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = false;
    }

    public function delete(string $code, DeleteSubject $deleteSubject): void
    {
        $subject = $this->subject($code);
        $this->authorize('delete', $subject);

        $deleteSubject->handle($subject);

        session()->flash('status', __('subjects.deleted'));
    }

    public function render(): View
    {
        return view('livewire.academic.subject-index', [
            'subjects' => Matiere::query()->forClasse($this->niveau, $this->mention)->orderBy('CodeMatiere')->get(),
            'canWrite' => auth()->user()?->can('create', [Matiere::class, $this->mention]) ?? false,
        ]);
    }

    private function subject(string $code): Matiere
    {
        return Matiere::query()->forClasse($this->niveau, $this->mention)->findOrFail($code);
    }
}
