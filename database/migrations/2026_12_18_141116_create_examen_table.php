<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examen', function (Blueprint $table): void {
            $table->string('CodeExam', 50)->primary();
            $table->string('CodeNiveau', 5);
            $table->string('CodeMention', 5);
            $table->string('CodeMatiere', 10);
            $table->date('DateExam');
            $table->index('CodeMatiere', 'idx_exam_matiere');
            $table->index(['CodeNiveau', 'CodeMention'], 'idx_exam_classe');
            $table->foreign(['CodeNiveau', 'CodeMention'], 'fk_exam_classe')->references(['CodeNiveau', 'CodeMention'])->on('classe')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('CodeMatiere', 'fk_exam_matiere')->references('CodeMatiere')->on('matiere')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examen');
    }
};
