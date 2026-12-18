<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('controle', function (Blueprint $table): void {
            $table->string('CodeExam', 50);
            $table->integer('NumEtu');
            $table->decimal('Note', 5, 2)->nullable();
            $table->primary(['CodeExam', 'NumEtu']);
            $table->index('NumEtu', 'idx_controle_etu');
            $table->foreign('CodeExam', 'fk_controle_exam')->references('CodeExam')->on('examen')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('NumEtu', 'fk_controle_etu')->references('NumEtu')->on('etudiant')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controle');
    }
};
