<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classe', function (Blueprint $table): void {
            $table->string('CodeNiveau', 5);
            $table->string('CodeMention', 5);
            $table->primary(['CodeNiveau', 'CodeMention']);
            $table->foreign('CodeNiveau', 'fk_classe_niveau')->references('CodeNiveau')->on('niveau')->cascadeOnUpdate();
            $table->foreign('CodeMention', 'fk_classe_mention')->references('CodeMention')->on('mention')->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classe');
    }
};
