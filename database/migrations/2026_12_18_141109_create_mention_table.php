<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mention', function (Blueprint $table): void {
            $table->string('CodeMention', 5)->primary();
            $table->string('NomMention', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mention');
    }
};
