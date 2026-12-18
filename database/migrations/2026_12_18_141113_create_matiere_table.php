<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matiere', function (Blueprint $table): void {
            $table->string('CodeMatiere', 10)->primary();
            $table->string('NomMatiere', 100);
            $table->integer('CoeffMatiere')->default(1);
            $table->string('CodeNiveau', 5);
            $table->string('CodeMention', 5);
            $table->index(['CodeNiveau', 'CodeMention'], 'idx_matiere_classe');
            $table->foreign(['CodeNiveau', 'CodeMention'], 'fk_matiere_classe')->references(['CodeNiveau', 'CodeMention'])->on('classe')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matiere');
    }
};
