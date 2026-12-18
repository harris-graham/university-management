<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presence', function (Blueprint $table): void {
            $table->integer('IdPresence', true);
            $table->integer('NumEtu');
            $table->integer('IdSeance');
            $table->date('DatePresence');
            $table->enum('Statut', ['Present', 'Absent', 'Excuse'])->default('Present');
            $table->string('Motif', 255)->nullable();
            $table->index(['IdSeance', 'DatePresence'], 'idx_presence_seance');
            $table->foreign('NumEtu', 'fk_presence_etu')->references('NumEtu')->on('etudiant')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('IdSeance', 'fk_presence_seance')->references('IdSeance')->on('emploi_du_temps')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presence');
    }
};
