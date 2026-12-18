<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Enums;

enum Nationalite: string
{
    case Malagasy = 'Malagasy';
    case Autre = 'Autre';

    public function label(): string
    {
        return __('students.nationalite.'.$this->value);
    }
}
