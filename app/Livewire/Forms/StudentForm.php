<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Domain\Enrollment\Data\StudentData;
use App\Domain\Enrollment\Enums\Nationalite;
use App\Domain\Enrollment\Enums\Sexe;
use App\Models\Etudiant;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class StudentForm extends Form
{
    public string $lastName = '';

    public string $firstName = '';

    public string $birthDate = '';

    public string $nationalId = '';

    public string $sex = '';

    public string $nationality = 'Malagasy';

    public string $phone = '';

    public string $address = '';

    public string $email = '';

    public ?int $ignoreId = null;

    public function fillFrom(Etudiant $student): void
    {
        $this->ignoreId = $student->NumEtu;
        $this->lastName = $student->NomEtu;
        $this->firstName = $student->PrenomEtu;
        $this->birthDate = $student->DateNaiss?->toDateString() ?? '';
        $this->nationalId = $student->CinEtu ?? '';
        $this->sex = $student->SexeEtu;
        $this->nationality = $student->NationEtu;
        $this->phone = $student->TelEtu ?? '';
        $this->address = $student->AdresseEtu ?? '';
        $this->email = $student->EmailEtu ?? '';
    }

    public function toData(): StudentData
    {
        return new StudentData(
            lastName: $this->lastName,
            firstName: $this->firstName,
            birthDate: $this->birthDate,
            nationalId: $this->nationalId === '' ? null : $this->nationalId,
            sex: Sexe::from($this->sex),
            nationality: Nationalite::from($this->nationality),
            phone: $this->phone === '' ? null : $this->phone,
            address: $this->address === '' ? null : $this->address,
            email: $this->email === '' ? null : $this->email,
        );
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'lastName' => ['required', 'string', 'max:50', "regex:/^[\\pL\\s'-]+$/u"],
            'firstName' => ['required', 'string', 'max:60', "regex:/^[\\pL\\s'-]+$/u"],
            'birthDate' => ['required', 'date', 'before:today'],
            'nationalId' => ['nullable', 'regex:/^\d{12}$/', Rule::unique('etudiant', 'CinEtu')->ignore($this->ignoreId, 'NumEtu')],
            'sex' => ['required', Rule::enum(Sexe::class)],
            'nationality' => ['required', Rule::enum(Nationalite::class)],
            'phone' => ['nullable', 'regex:/^[0-9+ ]+$/', 'max:20'],
            'address' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
