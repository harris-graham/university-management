<?php

declare(strict_types=1);

use App\Domain\Assessment\Actions\BackfillExamYears;
use App\Models\AnneeUniv;
use App\Models\Examen;

it('sets the year found after the underscore of the exam code', function (): void {
    AnneeUniv::factory()->create(['AnneeUniv' => '2025-2026']);
    $exam = Examen::factory()->create(['CodeExam' => 'L1-IG-MAT01_2025-2026']);
    Examen::query()->whereKey($exam->CodeExam)->update(['AnneeUniv' => null]);

    $updated = (new BackfillExamYears)->handle();

    expect($updated)->toBe(1)
        ->and(Examen::query()->findOrFail('L1-IG-MAT01_2025-2026')->AnneeUniv)->toBe('2025-2026');
});

it('leaves exams alone when their year is unknown or already set', function (): void {
    $exam = Examen::factory()->create(['CodeExam' => 'L1-IG-MAT02_1999-2000']);
    Examen::query()->whereKey($exam->CodeExam)->update(['AnneeUniv' => null]);
    $dated = Examen::factory()->create();

    expect((new BackfillExamYears)->handle())->toBe(0)
        ->and(Examen::query()->findOrFail('L1-IG-MAT02_1999-2000')->AnneeUniv)->toBeNull()
        ->and(Examen::query()->findOrFail($dated->CodeExam)->AnneeUniv)->not->toBeNull();
});
