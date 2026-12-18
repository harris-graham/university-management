<?php

declare(strict_types=1);

namespace App\Livewire\Academic;

use App\Domain\Academic\Actions\OpenAcademicYear;
use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Livewire\Forms\AcademicYearForm;
use App\Models\AnneeUniv;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class OpenYearForm extends Component
{
    public AcademicYearForm $form;

    public function mount(CurrentAcademicYear $currentYear): void
    {
        $this->authorize('create', AnneeUniv::class);

        $this->form->year = $currentYear->next() ?? '';
    }

    public function save(OpenAcademicYear $openAcademicYear): void
    {
        $this->authorize('create', AnneeUniv::class);

        $this->form->validate();

        $openAcademicYear->handle($this->form->year);

        session()->flash('status', __('years.opened', ['year' => $this->form->year]));

        $this->redirectRoute('classes.index', navigate: true);
    }

    public function render(CurrentAcademicYear $currentYear): View
    {
        return view('livewire.academic.open-year-form', ['current' => $currentYear->get()]);
    }
}
