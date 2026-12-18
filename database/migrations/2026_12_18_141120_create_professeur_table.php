<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professeur', function (Blueprint $table): void {
            $table->integer('IdProf', true);
            $table->string('NomProf', 50);
            $table->string('PrenomProf', 60);
            $table->string('EmailProf', 100)->nullable();
            $table->string('TelProf', 20)->nullable();
            $table->string('GradeProf', 50)->nullable()->default('Enseignant');
            $table->string('SpecialiteProf', 100)->nullable();
            $table->date('DateRecrutement')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professeur');
    }
};
