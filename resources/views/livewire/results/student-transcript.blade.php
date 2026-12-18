<div class="space-y-4">
    <div>
        <a href="{{ route('results.index', ['niveau' => $student->CodeNiveau, 'mention' => $student->CodeMention, 'year' => $year]) }}"
           class="text-sm text-indigo-700 hover:underline">&larr; {{ __('results.back') }}</a>
        <h1 class="text-xl font-semibold">{{ __('results.transcript_title', ['name' => $student->NomEtu.' '.$student->PrenomEtu]) }}</h1>
    </div>

    <div class="flex items-center gap-3 rounded-lg bg-white p-4 shadow">
        <select wire:model.live="year" class="rounded border border-slate-300 px-3 py-2">
            @foreach ($years as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
        <span class="rounded px-2 py-0.5 text-xs {{ $transcript->result->decision->isAdmitted() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $transcript->result->decision->label() }}</span>
        <span class="text-sm">{{ __('results.average') }} : <strong>{{ number_format($transcript->result->average, 2, ',', ' ') }}</strong></span>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('exams.subject') }}</th>
                    <th class="px-4 py-2">{{ __('exams.date') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('subjects.coefficient') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('exams.grade') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transcript->lines as $line)
                    <tr wire:key="line-{{ $loop->index }}" class="border-t border-slate-100">
                        <td class="px-4 py-2 font-medium">{{ $line->subject }}</td>
                        <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($line->date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-right">{{ $line->coefficient }}</td>
                        <td class="px-4 py-2 text-right">{{ $line->grade === null ? __('exams.absent') : number_format($line->grade, 2, ',', ' ') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">{{ __('exams.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
