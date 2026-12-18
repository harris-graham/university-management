<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification', function (Blueprint $table): void {
            $table->integer('IdNotif', true);
            $table->integer('IdUGU');
            $table->string('Message', 255);
            $table->enum('TypeNotif', ['info', 'warning', 'success', 'danger'])->default('info');
            $table->boolean('Lu')->default(false);
            $table->timestamp('DateCreation')->nullable()->useCurrent();
            $table->index('IdUGU', 'idx_notif_user');
            $table->foreign('IdUGU', 'fk_notif_user')->references('IdUGU')->on('utilisateur')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
