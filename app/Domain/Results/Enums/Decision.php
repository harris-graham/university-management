<?php

declare(strict_types=1);

namespace App\Domain\Results\Enums;

enum Decision: string
{
    case Admitted = 'admitted';
    case Failed = 'failed';
    case Incomplete = 'incomplete';

    public function label(): string
    {
        return __('results.decision.'.$this->value);
    }

    public function isAdmitted(): bool
    {
        return $this === self::Admitted;
    }
}
