<?php

declare(strict_types=1);

use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

/**
 * The weighted average query used by legacy/resultat.php, for one student.
 */
function moyenneGenerale(Etudiant $etudiant): stdClass
{
    return DB::table('etudiant as et')
        ->join('examen as ex', function (JoinClause $join): void {
            $join->on('et.CodeNiveau', '=', 'ex.CodeNiveau')->on('et.CodeMention', '=', 'ex.CodeMention');
        })
        ->join('matiere as m', 'ex.CodeMatiere', '=', 'm.CodeMatiere')
        ->leftJoin('controle as c', function (JoinClause $join): void {
            $join->on('et.NumEtu', '=', 'c.NumEtu')->on('ex.CodeExam', '=', 'c.CodeExam');
        })
        ->where('et.NumEtu', $etudiant->NumEtu)
        ->groupBy('et.NumEtu')
        ->selectRaw('COUNT(c.Note) AS NbControle, COUNT(ex.CodeExam) AS NbExamen, SUM(m.CoeffMatiere * c.Note) / SUM(m.CoeffMatiere) AS MoyGen')
        ->sole();
}

it('computes the coefficient weighted average like the legacy result page', function (): void {
    $classe = Classe::factory()->create();
    $etudiant = Etudiant::factory()->forClasse($classe->CodeNiveau, $classe->CodeMention)->create();

    foreach ([[1, 10], [3, 14]] as [$coefficient, $note]) {
        $matiere = Matiere::factory()
            ->forClasse($classe->CodeNiveau, $classe->CodeMention)
            ->create(['CoeffMatiere' => $coefficient]);
        $examen = Examen::factory()->create([
            'CodeNiveau' => $classe->CodeNiveau,
            'CodeMention' => $classe->CodeMention,
            'CodeMatiere' => $matiere->CodeMatiere,
        ]);

        Controle::query()->create([
            'CodeExam' => $examen->CodeExam,
            'NumEtu' => $etudiant->NumEtu,
            'Note' => $note,
        ]);
    }

    $resultat = moyenneGenerale($etudiant);

    expect($resultat->MoyGen)->toEqualWithDelta(13.0, 0.001)
        ->and($resultat->NbControle)->toEqual(2)
        ->and($resultat->NbExamen)->toEqual(2);
});
