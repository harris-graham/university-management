<?php

declare(strict_types=1);

use App\Models\Controle;
use App\Models\Enseigner;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Notification;
use App\Models\Presence;
use App\Models\Utilisateur;

it('walks from a student to the subject of an exam through controles', function (): void {
    $controle = Controle::factory()->create();

    $etudiant = Etudiant::query()->findOrFail($controle->NumEtu);

    expect($etudiant->controles)->toHaveCount(1)
        ->and($etudiant->controles->first()?->examen?->matiere)->toBeInstanceOf(Matiere::class)
        ->and($etudiant->niveau?->CodeNiveau)->toBe($etudiant->CodeNiveau)
        ->and($etudiant->mention?->CodeMention)->toBe($etudiant->CodeMention);
});

it('keeps a controle in the same class as its student and exam', function (): void {
    $controle = Controle::factory()->create();

    expect($controle->etudiant?->CodeNiveau)->toBe($controle->examen?->CodeNiveau)
        ->and($controle->etudiant?->CodeMention)->toBe($controle->examen?->CodeMention);
});

it('casts a note to two decimals and allows a missing note', function (): void {
    $withNote = Controle::factory()->create(['Note' => 12.5]);
    $without = Controle::factory()->withoutNote()->create();

    $reload = fn (Controle $controle): Controle => Controle::query()
        ->where('CodeExam', $controle->CodeExam)
        ->where('NumEtu', $controle->NumEtu)
        ->firstOrFail();

    expect($reload($withNote)->Note)->toBe('12.50')
        ->and($reload($without)->Note)->toBeNull();
});

it('links teachers and subjects through enseigner', function (): void {
    $enseigner = Enseigner::factory()->create();

    $matiere = Matiere::query()->findOrFail($enseigner->CodeMatiere);

    expect($matiere->professeurs)->toHaveCount(1)
        ->and($matiere->professeurs->first()?->IdProf)->toBe($enseigner->IdProf)
        ->and($matiere->professeurs()->wherePivot('AnneeUniv', $enseigner->AnneeUniv)->count())->toBe(1);
});

it('links attendance to a session and its subject', function (): void {
    $presence = Presence::factory()->create();

    expect($presence->seance?->matiere)->toBeInstanceOf(Matiere::class)
        ->and($presence->etudiant?->presences)->toHaveCount(1);
});

it('stores the creation date of users, notifications and logs', function (): void {
    $utilisateur = Utilisateur::factory()->create();
    Notification::factory()->create(['IdUGU' => $utilisateur->IdUGU]);

    expect($utilisateur->fresh()?->DateCreation)->not->toBeNull()
        ->and($utilisateur->notifications)->toHaveCount(1)
        ->and($utilisateur->notifications->first()?->DateCreation)->not->toBeNull();
});

it('hides the password hash when a user is serialised', function (): void {
    $utilisateur = Utilisateur::factory()->create();

    expect($utilisateur->toArray())->not->toHaveKey('MdpCGU');
});

it('deletes controles when a student is removed', function (): void {
    $controle = Controle::factory()->create();

    Etudiant::query()->whereKey($controle->NumEtu)->forceDelete();

    expect(Controle::query()->where('NumEtu', $controle->NumEtu)->exists())->toBeFalse();
});
