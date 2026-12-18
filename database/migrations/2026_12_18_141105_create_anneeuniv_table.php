<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anneeuniv', function (Blueprint $table): void {
            $table->string('AnneeUniv', 9)->primary();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anneeuniv');
    }
};
