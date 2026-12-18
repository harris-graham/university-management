<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

/**
 * Fake demo data for local development, built on top of ReferenceDataSeeder.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        Utilisateur::factory()->scolarite()->create(['NomCGU' => 'scolarite', 'Email' => 'scolarite@example.com']);
        Utilisateur::factory()->respMention('IG')->create(['NomCGU' => 'respmention', 'Email' => 'respmention@example.com']);
        Utilisateur::factory()->secretaire()->create(['NomCGU' => 'secretaire', 'Email' => 'secretaire@example.com']);

        $classe = Classe::query()->forClasse('L1', 'IG')->firstOrFail();

        $matieres = Matiere::factory()
            ->count(4)
            ->forClasse($classe->CodeNiveau, $classe->CodeMention)
            ->create();

        $etudiants = Etudiant::factory()
            ->count(15)
            ->forClasse($classe->CodeNiveau, $classe->CodeMention)
            ->create();

        foreach ($matieres as $matiere) {
            $examen = Examen::factory()->create([
                'CodeNiveau' => $matiere->CodeNiveau,
                'CodeMention' => $matiere->CodeMention,
                'CodeMatiere' => $matiere->CodeMatiere,
            ]);

            foreach ($etudiants as $etudiant) {
                Controle::query()->create([
                    'CodeExam' => $examen->CodeExam,
                    'NumEtu' => $etudiant->NumEtu,
                    'Note' => fake()->randomFloat(2, 0, 20),
                ]);
            }
        }
    }
}
