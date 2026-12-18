<?php

declare(strict_types=1);

namespace App\Domain\Assessment\Actions;

use App\Models\Examen;

final class RescheduleExam
{
    public function handle(Examen $exam, string $date): Examen
    {
        $exam->update(['DateExam' => $date]);

        return $exam;
    }
}
