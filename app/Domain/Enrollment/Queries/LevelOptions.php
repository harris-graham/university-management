<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Queries;

use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Niveau;

/**
 * Which levels a student may be enrolled in or re-enrolled into.
 */
final class LevelOptions
{
    /**
     * Entry levels: only L1 (NumNiveau 1) and M1 (NumNiveau 4) accept new students.
     *
     * @return array<int, string>
     */
    public function forEnrollment(): array
    {
        return Niveau::query()
            ->whereIn('NumNiveau', [1, 4])
            ->orderBy('NumNiveau')
            ->get()
            ->map(fn (Niveau $niveau): string => $niveau->CodeNiveau)
            ->values()
            ->all();
    }

    /**
     * The student's current level, or the next one when that class exists for their mention.
     *
     * @return array<int, string>
     */
    public function forReEnrollment(Etudiant $student): array
    {
        $current = Niveau::query()->where('CodeNiveau', $student->CodeNiveau)->first();

        if ($current === null) {
            return [$student->CodeNiveau];
        }

        $next = Niveau::query()->where('NumNiveau', $current->NumNiveau + 1)->first();
        $options = [$current->CodeNiveau];

        if ($next !== null && Classe::query()->forClasse($next->CodeNiveau, $student->CodeMention)->exists()) {
            $options[] = $next->CodeNiveau;
        }

        return $options;
    }
}
