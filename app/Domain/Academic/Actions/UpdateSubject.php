<?php

declare(strict_types=1);

namespace App\Domain\Academic\Actions;

use App\Models\Matiere;

final class UpdateSubject
{
    public function handle(Matiere $subject, string $name, int $coefficient): Matiere
    {
        $subject->update(['NomMatiere' => $name, 'CoeffMatiere' => $coefficient]);

        return $subject;
    }
}
