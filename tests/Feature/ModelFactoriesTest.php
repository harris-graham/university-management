<?php

declare(strict_types=1);

use App\Models\AnneeUniv;
use App\Models\AuditLog;
use App\Models\Classe;
use App\Models\Controle;
use App\Models\EmploiDuTemps;
use App\Models\Enseigner;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use App\Models\Mention;
use App\Models\Niveau;
use App\Models\Notification;
use App\Models\Presence;
use App\Models\Professeur;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

dataset('factories', [
    'AnneeUniv' => [fn (): Factory => AnneeUniv::factory()],
    'Niveau' => [fn (): Factory => Niveau::factory()],
    'Mention' => [fn (): Factory => Mention::factory()],
    'Classe' => [fn (): Factory => Classe::factory()],
    'Matiere' => [fn (): Factory => Matiere::factory()],
    'Etudiant' => [fn (): Factory => Etudiant::factory()],
    'Examen' => [fn (): Factory => Examen::factory()],
    'Controle' => [fn (): Factory => Controle::factory()],
    'Professeur' => [fn (): Factory => Professeur::factory()],
    'Enseigner' => [fn (): Factory => Enseigner::factory()],
    'EmploiDuTemps' => [fn (): Factory => EmploiDuTemps::factory()],
    'Presence' => [fn (): Factory => Presence::factory()],
    'Utilisateur' => [fn (): Factory => Utilisateur::factory()],
    'Notification' => [fn (): Factory => Notification::factory()],
    'AuditLog' => [fn (): Factory => AuditLog::factory()],
]);

it('persists a row through the factory', function (Closure $factory): void {
    /** @var Factory<Model> $instance */
    $instance = $factory();

    expect($instance->create())->toBeInstanceOf(Model::class);
})->with('factories');

it('persists several rows without key collisions', function (Closure $factory): void {
    /** @var Factory<Model> $instance */
    $instance = $factory();

    expect($instance->count(3)->create())->toHaveCount(3);
})->with('factories');
