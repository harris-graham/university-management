<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Enums;

enum Sexe: string
{
    case Masculin = 'Masculin';
    case Feminin = 'Feminin';

    public function label(): string
    {
        return __('students.sexe.'.$this->value);
    }
}
