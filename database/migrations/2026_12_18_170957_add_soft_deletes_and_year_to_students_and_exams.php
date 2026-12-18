<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('etudiant', function (Blueprint $table): void {
            $table->softDeletes();
        });

        Schema::table('examen', function (Blueprint $table): void {
            $table->string('AnneeUniv', 9)->nullable();
            $table->index('AnneeUniv', 'idx_exam_annee');
            $table->foreign('AnneeUniv', 'fk_exam_annee')->references('AnneeUniv')->on('anneeuniv')->nullOnDelete()->cascadeOnUpdate();
        });

        $this->backfillExamYears();
    }

    public function down(): void
    {
        Schema::table('examen', function (Blueprint $table): void {
            $table->dropForeign('fk_exam_annee');
            $table->dropIndex('idx_exam_annee');
            $table->dropColumn('AnneeUniv');
        });

        Schema::table('etudiant', function (Blueprint $table): void {
            $table->dropSoftDeletes();
        });
    }

    /**
     * Legacy exam codes look like "L1-IG-MAT01_2024-2025": the year is the suffix after "_".
     */
    private function backfillExamYears(): void
    {
        foreach (DB::table('anneeuniv')->pluck('AnneeUniv') as $year) {
            if (! is_string($year)) {
                continue;
            }

            DB::table('examen')
                ->whereNull('AnneeUniv')
                ->where('CodeExam', 'like', '%_'.$year)
                ->update(['AnneeUniv' => $year]);
        }
    }
};
