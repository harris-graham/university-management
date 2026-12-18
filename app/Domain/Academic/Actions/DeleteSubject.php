<?php

declare(strict_types=1);

namespace App\Domain\Academic\Actions;

use App\Models\Matiere;

final class DeleteSubject
{
    public function handle(Matiere $subject): void
    {
        $subject->delete();
    }
}
