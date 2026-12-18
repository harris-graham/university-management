<?php

declare(strict_types=1);

namespace App\Livewire\Enrollment;

use App\Domain\Enrollment\Actions\ExpelStudent;
use App\Domain\Enrollment\Actions\RestoreStudent;
use App\Domain\Enrollment\Queries\StudentListQuery;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
final class StudentIndex extends Component
{
    use WithPagination;

    public string $niveau = '';

    public string $mention = '';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $year = '';

    #[Url]
    public bool $showExpelled = false;

    public function mount(string $niveau, string $mention): void
    {
        Classe::query()->forClasse($niveau, $mention)->firstOrFail();

        $this->niveau = $niveau;
        $this->mention = $mention;

        $this->authorize('viewClass', [Etudiant::class, $mention]);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedYear(): void
    {
        $this->resetPage();
    }

    public function updatedShowExpelled(): void
    {
        $this->resetPage();
    }

    public function expel(int $id, ExpelStudent $expelStudent): void
    {
        $student = $this->student($id);
        $this->authorize('delete', $student);

        $expelStudent->handle($student);

        session()->flash('status', __('students.expelled'));
    }

    public function restore(int $id, RestoreStudent $restoreStudent): void
    {
        $student = $this->student($id, withTrashed: true);
        $this->authorize('delete', $student);

        $restoreStudent->handle($student);

        session()->flash('status', __('students.restored'));
    }

    public function render(StudentListQuery $students): View
    {
        return view('livewire.enrollment.student-index', [
            'students' => $students->paginate($this->niveau, $this->mention, $this->year, $this->search, $this->showExpelled),
            'years' => AnneeUniv::query()->orderByDesc('AnneeUniv')->pluck('AnneeUniv'),
            'canManage' => auth()->user()?->can('create', Etudiant::class) ?? false,
        ]);
    }

    private function student(int $id, bool $withTrashed = false): Etudiant
    {
        return Etudiant::query()
            ->forClasse($this->niveau, $this->mention)
            ->when($withTrashed, fn ($query) => $query->withTrashed())
            ->findOrFail($id);
    }
}
