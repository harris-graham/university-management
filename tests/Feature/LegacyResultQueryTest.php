<?php

declare(strict_types=1);

use App\Domain\Results\Queries\ClassResultsQuery;
use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;

it('computes the coefficient weighted average like the legacy result page', function (): void {
    $classe = Classe::factory()->create();
    $annee = AnneeUniv::factory()->create();
    $etudiant = Etudiant::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create();

    foreach ([[1, 10], [3, 14]] as [$coefficient, $note]) {
        $matiere = Matiere::factory()
            ->forClasse($classe->CodeNiveau, $classe->CodeMention)
            ->create(['CoeffMatiere' => $coefficient]);
        $examen = Examen::factory()->create([
            'CodeNiveau' => $classe->CodeNiveau,
            'CodeMention' => $classe->CodeMention,
            'CodeMatiere' => $matiere->CodeMatiere,
            'AnneeUniv' => $annee->AnneeUniv,
        ]);

        Controle::query()->create([
            'CodeExam' => $examen->CodeExam,
            'NumEtu' => $etudiant->NumEtu,
            'Note' => $note,
        ]);
    }

    $resultat = resolve(ClassResultsQuery::class)->get($classe->CodeNiveau, $classe->CodeMention, $annee->AnneeUniv)->sole();

    expect($resultat->average)->toEqualWithDelta(13.0, 0.001)
        ->and($resultat->gradedCount)->toBe(2)
        ->and($resultat->examCount)->toBe(2);
});
