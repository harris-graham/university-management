<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emploi_du_temps', function (Blueprint $table): void {
            $table->integer('IdSeance', true);
            $table->string('CodeNiveau', 5);
            $table->string('CodeMention', 5);
            $table->string('CodeMatiere', 10);
            $table->integer('IdProf')->nullable();
            $table->enum('JourSemaine', ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']);
            $table->time('HeureDebut');
            $table->time('HeureFin');
            $table->string('Salle', 30)->nullable();
            $table->string('AnneeUniv', 9);
            $table->index(['CodeNiveau', 'CodeMention'], 'idx_edt_classe');
            $table->foreign(['CodeNiveau', 'CodeMention'], 'fk_edt_classe')->references(['CodeNiveau', 'CodeMention'])->on('classe')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('CodeMatiere', 'fk_edt_matiere')->references('CodeMatiere')->on('matiere')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('IdProf', 'fk_edt_prof')->references('IdProf')->on('professeur')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('AnneeUniv', 'fk_edt_annee')->references('AnneeUniv')->on('anneeuniv')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emploi_du_temps');
    }
};
