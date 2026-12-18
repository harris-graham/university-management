<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Livewire\Form;

final class ExamForm extends Form
{
    public string $subject = '';

    public string $date = '';

    /**
     * @return array<string, list<string>>
     */
    protected function rules(): array
    {
        return [
            'subject' => ['required', 'string'],
            'date' => ['required', 'date'],
        ];
    }
}
