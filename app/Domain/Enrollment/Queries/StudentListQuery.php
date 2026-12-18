<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Queries;

use App\Models\Etudiant;
use Illuminate\Pagination\LengthAwarePaginator;

final class StudentListQuery
{
    /**
     * @return LengthAwarePaginator<int, Etudiant>
     */
    public function paginate(
        string $codeNiveau,
        string $codeMention,
        ?string $year = null,
        string $search = '',
        bool $includeExpelled = false,
        int $perPage = 15,
    ): LengthAwarePaginator {
        return Etudiant::query()
            ->forClasse($codeNiveau, $codeMention)
            ->when($includeExpelled, fn ($query) => $query->withTrashed())
            ->when($year !== null && $year !== '', fn ($query) => $query->where('AnneeUniv', $year))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('NomEtu', 'like', $like)->orWhere('PrenomEtu', 'like', $like)->orWhere('CinEtu', 'like', $like);
                });
            })
            ->orderBy('NomEtu')
            ->orderBy('PrenomEtu')
            ->paginate($perPage);
    }
}
