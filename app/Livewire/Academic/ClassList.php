<?php

declare(strict_types=1);

namespace App\Livewire\Academic;

use App\Domain\Academic\Queries\ClassOverviewQuery;
use App\Domain\Academic\Queries\CurrentAcademicYear;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class ClassList extends Component
{
    public function mount(): void
    {
        $this->authorize('viewAny', Etudiant::class);
    }

    public function render(CurrentAcademicYear $currentYear, ClassOverviewQuery $overview): View
    {
        $year = $currentYear->get();

        return view('livewire.academic.class-list', [
            'year' => $year,
            'classes' => $overview->get($year),
        ]);
    }
}
