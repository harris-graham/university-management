<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AnneeUniv;
use App\Models\Classe;
use App\Models\Mention;
use App\Models\Niveau;
use Illuminate\Database\Seeder;

/**
 * Reference data copied from the legacy gestion_universite database.
 */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $niveaux = [
            [1, 'L1', 'Première année Licence', 'Licence'],
            [2, 'L2', 'Deuxième année Licence', 'Licence'],
            [3, 'L3', 'Troisième année Licence', 'Licence'],
            [4, 'M1', 'Première année Master', 'Master'],
            [5, 'M2', 'Deuxième année Master', 'Master'],
        ];

        foreach ($niveaux as [$numNiveau, $codeNiveau, $nomNiveau, $nomCycle]) {
            Niveau::query()->updateOrCreate(
                ['NumNiveau' => $numNiveau],
                ['CodeNiveau' => $codeNiveau, 'NomNiveau' => $nomNiveau, 'NomCycle' => $nomCycle],
            );
        }

        $mentions = [
            'GB' => 'Gestion des Entreprises et du Commerce',
            'GF' => 'Gestion Financière et Comptable',
            'IG' => 'Informatique de Gestion',
        ];

        foreach ($mentions as $codeMention => $nomMention) {
            Mention::query()->updateOrCreate(
                ['CodeMention' => $codeMention],
                ['NomMention' => $nomMention],
            );
        }

        foreach (array_column($niveaux, 1) as $codeNiveau) {
            foreach (array_keys($mentions) as $codeMention) {
                Classe::query()->forClasse($codeNiveau, $codeMention)->firstOrCreate([
                    'CodeNiveau' => $codeNiveau,
                    'CodeMention' => $codeMention,
                ]);
            }
        }

        foreach (['2023-2024', '2024-2025', '2025-2026'] as $anneeUniv) {
            AnneeUniv::query()->firstOrCreate(['AnneeUniv' => $anneeUniv]);
        }
    }
}
