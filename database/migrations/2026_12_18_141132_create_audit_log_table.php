<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table): void {
            $table->integer('IdLog', true);
            $table->integer('IdUGU')->nullable();
            $table->string('Action', 50);
            $table->string('Cible', 100)->nullable();
            $table->text('Details')->nullable();
            $table->string('IpAddress', 45)->nullable();
            $table->timestamp('DateLog')->nullable()->useCurrent();
            $table->index('IdUGU', 'idx_audit_user');
            $table->foreign('IdUGU', 'fk_audit_user')->references('IdUGU')->on('utilisateur')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
    }
};
