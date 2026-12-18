<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Actions;

use App\Models\Etudiant;

final class RestoreStudent
{
    public function handle(Etudiant $student): void
    {
        $student->restore();
    }
}
