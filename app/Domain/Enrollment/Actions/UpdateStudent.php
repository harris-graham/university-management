<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Actions;

use App\Domain\Enrollment\Data\StudentData;
use App\Models\Etudiant;

final class UpdateStudent
{
    public function handle(Etudiant $student, StudentData $data): Etudiant
    {
        $student->update($data->toAttributes());

        return $student;
    }
}
