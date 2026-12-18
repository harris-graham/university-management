<?php

declare(strict_types=1);

namespace App\Livewire\Results;

use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Domain\Results\Queries\StudentTranscriptQuery;
use App\Models\AnneeUniv;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class StudentTranscript extends Component
{
    public Etudiant $student;

    #[Url]
    public string $year = '';

    public function mount(Etudiant $student, CurrentAcademicYear $currentYear): void
    {
        $this->authorize('view', $student);

        $this->student = $student;
        $this->year = $this->year !== '' ? $this->year : ($currentYear->get() ?? '');
    }

    public function render(StudentTranscriptQuery $transcript): View
    {
        return view('livewire.results.student-transcript', [
            'transcript' => $transcript->get($this->student, $this->year),
            'years' => AnneeUniv::query()->orderByDesc('AnneeUniv')->pluck('AnneeUniv'),
        ]);
    }
}
