<?php

declare(strict_types=1);

namespace App\Domain\Academic\Queries;

use App\Models\AnneeUniv;

/**
 * The current academic year is the most recent one (replaces legacy barrenav.php).
 */
final class CurrentAcademicYear
{
    public function get(): ?string
    {
        $year = AnneeUniv::query()->max('AnneeUniv');

        return is_string($year) ? $year : null;
    }

    /**
     * The year that would follow the current one, e.g. "2025-2026" gives "2026-2027".
     */
    public function next(): ?string
    {
        $current = $this->get();

        if ($current === null || preg_match('/^(\d{4})-(\d{4})$/', $current, $m) !== 1) {
            return null;
        }

        return ((int) $m[2]).'-'.((int) $m[2] + 1);
    }
}
