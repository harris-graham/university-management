<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Livewire\Form;

final class SubjectForm extends Form
{
    public string $code = '';

    public string $name = '';

    public int $coefficient = 1;

    public bool $editing = false;

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'code' => $this->editing
                ? ['required', 'string', 'max:10']
                : ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:matiere,CodeMatiere'],
            'name' => ['required', 'string', 'max:100'],
            'coefficient' => ['required', 'integer', 'between:1,9'],
        ];
    }
}
