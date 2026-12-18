<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur', function (Blueprint $table): void {
            $table->integer('IdUGU', true);
            $table->string('NomCGU', 30)->unique('uk_nom_cgu');
            $table->string('MdpCGU', 255);
            $table->string('RoleUGU', 50);
            $table->string('AbrRole', 10);
            $table->string('Email', 100)->nullable();
            $table->timestamp('DateCreation')->nullable()->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateur');
    }
};
