<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Domain\Academic\Queries\CurrentAcademicYear;
use Closure;
use Livewire\Form;

final class AcademicYearForm extends Form
{
    public string $year = '';

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'year' => [
                'required',
                'regex:/^\d{4}-\d{4}$/',
                'unique:anneeuniv,AnneeUniv',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $expected = resolve(CurrentAcademicYear::class)->next();

                    if ($expected !== null && $value !== $expected) {
                        $fail(__('years.must_follow', ['expected' => $expected]));
                    }
                },
            ],
        ];
    }
}
