<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('exams.index', ['niveau' => $exam->CodeNiveau, 'mention' => $exam->CodeMention, 'year' => $exam->AnneeUniv]) }}"
               class="text-sm text-indigo-700 hover:underline">&larr; {{ __('exams.back') }}</a>
            <h1 class="text-xl font-semibold">
                {{ __('exams.sheet_title', ['subject' => $exam->matiere?->NomMatiere, 'class' => $exam->CodeNiveau.' '.$exam->CodeMention]) }}
            </h1>
            <p class="text-sm text-slate-500">{{ $exam->DateExam->format('d/m/Y') }} — {{ $exam->AnneeUniv }}</p>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model.live="onlyAbsent"> {{ __('exams.only_absent') }}
        </label>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('students.number') }}</th>
                    <th class="px-4 py-2">{{ __('students.last_name') }}</th>
                    <th class="px-4 py-2">{{ __('students.first_name') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('exams.grade') }} /20</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="grade-{{ $row->student->NumEtu }}" class="border-t border-slate-100 {{ $row->isAbsent() ? 'bg-amber-50' : '' }}">
                        <td class="px-4 py-2">{{ $row->student->NumEtu }}</td>
                        <td class="px-4 py-2 font-medium">{{ $row->student->NomEtu }}</td>
                        <td class="px-4 py-2">{{ $row->student->PrenomEtu }}</td>
                        <td class="px-4 py-2 text-right">
                            @if ($canWrite)
                                <input type="text" inputmode="decimal" wire:model.blur="grades.{{ $row->student->NumEtu }}"
                                       class="w-24 rounded border border-slate-300 px-2 py-1 text-right">
                                @error('grades.'.$row->student->NumEtu) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                            @else
                                {{ $row->grade ?? __('exams.absent') }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">{{ __('students.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
