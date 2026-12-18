<?php

declare(strict_types=1);

namespace App\Domain\Results\Queries;

use App\Domain\Results\Data\Transcript;
use App\Domain\Results\Data\TranscriptLine;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;

/**
 * A student's grades, subject by subject, for one academic year (legacy detailnote.php).
 */
final readonly class StudentTranscriptQuery
{
    public function __construct(private ResultCalculator $calculator) {}

    public function get(Etudiant $student, string $year): Transcript
    {
        $exams = Examen::query()
            ->forClasse($student->CodeNiveau, $student->CodeMention)
            ->where('AnneeUniv', $year)
            ->with('matiere')
            ->orderBy('DateExam')
            ->get();

        $grades = Controle::query()
            ->where('NumEtu', $student->NumEtu)
            ->whereIn('CodeExam', $exams->modelKeys())
            ->whereNotNull('Note')
            ->get(['CodeExam', 'Note'])
            ->mapWithKeys(fn (Controle $controle): array => [$controle->CodeExam => (float) $controle->Note]);

        $lines = $exams->map(fn (Examen $exam): TranscriptLine => new TranscriptLine(
            $exam->matiere->NomMatiere ?? $exam->CodeMatiere,
            $exam->matiere->CoeffMatiere ?? 0,
            $exam->DateExam->toDateString(),
            $grades->get($exam->CodeExam),
        ));

        return new Transcript($lines, $this->calculator->calculate($student, $exams, $grades));
    }
}
