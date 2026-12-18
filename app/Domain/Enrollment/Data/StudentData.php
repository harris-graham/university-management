<?php

declare(strict_types=1);

namespace App\Domain\Enrollment\Data;

use App\Domain\Enrollment\Enums\Nationalite;
use App\Domain\Enrollment\Enums\Sexe;

/**
 * The identity fields of a student, shared by enrolment and editing.
 */
final readonly class StudentData
{
    public function __construct(
        public string $lastName,
        public string $firstName,
        public string $birthDate,
        public ?string $nationalId,
        public Sexe $sex,
        public Nationalite $nationality,
        public ?string $phone,
        public ?string $address,
        public ?string $email,
    ) {}

    /**
     * @return array<string, string|null>
     */
    public function toAttributes(): array
    {
        return [
            'NomEtu' => $this->lastName,
            'PrenomEtu' => $this->firstName,
            'DateNaiss' => $this->birthDate,
            'CinEtu' => $this->nationalId,
            'SexeEtu' => $this->sex->value,
            'NationEtu' => $this->nationality->value,
            'TelEtu' => $this->phone,
            'AdresseEtu' => $this->address,
            'EmailEtu' => $this->email,
        ];
    }
}
