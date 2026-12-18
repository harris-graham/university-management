<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enseigner', function (Blueprint $table): void {
            $table->integer('IdProf');
            $table->string('CodeMatiere', 10);
            $table->string('AnneeUniv', 9);
            $table->primary(['IdProf', 'CodeMatiere', 'AnneeUniv']);
            $table->foreign('IdProf', 'fk_ens_prof')->references('IdProf')->on('professeur')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('CodeMatiere', 'fk_ens_mat')->references('CodeMatiere')->on('matiere')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('AnneeUniv', 'fk_ens_annee')->references('AnneeUniv')->on('anneeuniv')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enseigner');
    }
};
