<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niveau', function (Blueprint $table): void {
            $table->integer('NumNiveau')->primary();
            $table->string('CodeNiveau', 5)->unique('uk_code_niveau');
            $table->string('NomNiveau', 50);
            $table->string('NomCycle', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveau');
    }
};
