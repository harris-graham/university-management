<?php

declare(strict_types=1);

namespace App\Domain\Academic\Queries;

use App\Domain\Academic\Data\ClassSummary;
use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Support\Collection;

/**
 * Every class with its number of (non-expelled) students for one academic year.
 */
final class ClassOverviewQuery
{
    /**
     * @return Collection<int, ClassSummary>
     */
    public function get(?string $year): Collection
    {
        $counts = Etudiant::query()
            ->when($year !== null, fn ($query) => $query->where('AnneeUniv', $year))
            ->get(['CodeNiveau', 'CodeMention'])
            ->countBy(fn (Etudiant $student): string => $student->CodeNiveau.'|'.$student->CodeMention);

        return Classe::query()
            ->with(['niveau', 'mention'])
            ->get()
            ->sortBy([
                fn (Classe $a, Classe $b): int => ($a->niveau->NumNiveau ?? 0) <=> ($b->niveau->NumNiveau ?? 0),
                fn (Classe $a, Classe $b): int => $a->CodeMention <=> $b->CodeMention,
            ])
            ->map(fn (Classe $classe): ClassSummary => new ClassSummary(
                $classe->CodeNiveau,
                $classe->CodeMention,
                $classe->niveau->NomNiveau ?? $classe->CodeNiveau,
                $classe->mention->NomMention ?? $classe->CodeMention,
                $counts[$classe->CodeNiveau.'|'.$classe->CodeMention] ?? 0,
            ))
            ->values();
    }
}
