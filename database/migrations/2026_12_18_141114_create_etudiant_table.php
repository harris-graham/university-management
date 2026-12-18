<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiant', function (Blueprint $table): void {
            $table->integer('NumEtu', true);
            $table->string('NomEtu', 50);
            $table->string('PrenomEtu', 60);
            $table->date('DateNaiss')->nullable();
            $table->string('CinEtu', 20)->nullable();
            $table->enum('SexeEtu', ['Masculin', 'Feminin']);
            $table->string('NationEtu', 30)->default('Malagasy');
            $table->string('TelEtu', 20)->nullable();
            $table->string('AdresseEtu', 100)->nullable();
            $table->string('EmailEtu', 100)->nullable();
            $table->date('DateInscr')->nullable();
            $table->string('AnneeUniv', 9)->nullable();
            $table->string('CodeNiveau', 5);
            $table->string('CodeMention', 5);
            $table->index(['CodeNiveau', 'CodeMention'], 'idx_etudiant_classe');
            $table->index('AnneeUniv', 'idx_etudiant_annee');
            $table->foreign('AnneeUniv', 'fk_etudiant_annee')->references('AnneeUniv')->on('anneeuniv')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign(['CodeNiveau', 'CodeMention'], 'fk_etudiant_classe')->references(['CodeNiveau', 'CodeMention'])->on('classe')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiant');
    }
};
