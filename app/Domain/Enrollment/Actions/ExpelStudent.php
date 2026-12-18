<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Actions;

use App\Models\Etudiant;

/**
 * Expulsion is a soft delete: the student's grades are kept and it can be undone.
 */
final class ExpelStudent
{
    public function handle(Etudiant $student): void
    {
        $student->delete();
    }
}
