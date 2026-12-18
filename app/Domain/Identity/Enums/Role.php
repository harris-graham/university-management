<?php

declare(strict_types=1);

namespace App\Domain\Identity\Enums;

enum Role: string
{
    case Scolarite = 'CSCO';
    case RespMention = 'RM';
    case Secretaire = 'SCR';

    public function label(): string
    {
        return __('roles.'.$this->value);
    }
}
