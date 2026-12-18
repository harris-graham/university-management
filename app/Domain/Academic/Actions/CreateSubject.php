<?php

declare(strict_types=1);

namespace App\Domain\Academic\Actions;

use App\Models\Matiere;

final class CreateSubject
{
    public function handle(string $code, string $name, int $coefficient, string $codeNiveau, string $codeMention): Matiere
    {
        return Matiere::query()->create([
            'CodeMatiere' => $code,
            'NomMatiere' => $name,
            'CoeffMatiere' => $coefficient,
            'CodeNiveau' => $codeNiveau,
            'CodeMention' => $codeMention,
        ]);
    }
}
