<?php

declare(strict_types=1);

namespace App\Livewire\Results;

use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Domain\Results\Data\StudentResult;
use App\Domain\Results\Queries\ClassResultsQuery;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class ClassResults extends Component
{
    public string $niveau = '';

    public string $mention = '';

    #[Url]
    public string $year = '';

    /**
     * One of "all", "admitted" or "not_admitted" (failed or incomplete).
     */
    #[Url]
    public string $filter = 'all';

    public function mount(string $niveau, string $mention, CurrentAcademicYear $currentYear): void
    {
        Classe::query()->forClasse($niveau, $mention)->firstOrFail();

        $this->niveau = $niveau;
        $this->mention = $mention;
        $this->year = $this->year !== '' ? $this->year : ($currentYear->get() ?? '');

        $this->authorize('viewClass', [Etudiant::class, $mention]);
    }

    public function render(ClassResultsQuery $results): View
    {
        $rows = $results->get($this->niveau, $this->mention, $this->year);

        $rows = match ($this->filter) {
            'admitted' => $rows->filter(fn (StudentResult $row): bool => $row->decision->isAdmitted()),
            'not_admitted' => $rows->reject(fn (StudentResult $row): bool => $row->decision->isAdmitted()),
            default => $rows,
        };

        return view('livewire.results.class-results', [
            'rows' => $rows->values(),
            'years' => AnneeUniv::query()->orderByDesc('AnneeUniv')->pluck('AnneeUniv'),
        ]);
    }
}
