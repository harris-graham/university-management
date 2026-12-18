<div class="space-y-4">
    <div>
        <a href="{{ route('classes.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; {{ __('classes.title') }}</a>
        <h1 class="text-xl font-semibold">{{ __('results.title', ['class' => $niveau.' '.$mention]) }}</h1>
    </div>

    <div class="flex flex-wrap items-center gap-4 rounded-lg bg-white p-4 shadow">
        <select wire:model.live="year" class="rounded border border-slate-300 px-3 py-2">
            @foreach ($years as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
        <div class="flex gap-2 text-sm">
            @foreach (['all' => 'results.all', 'admitted' => 'results.admitted', 'not_admitted' => 'results.not_admitted'] as $value => $label)
                <button type="button" wire:click="$set('filter', '{{ $value }}')"
                        class="rounded px-3 py-1 {{ $filter === $value ? 'bg-indigo-700 text-white' : 'bg-slate-100 hover:bg-slate-200' }}">{{ __($label) }}</button>
            @endforeach
        </div>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('results.rank') }}</th>
                    <th class="px-4 py-2">{{ __('students.last_name') }}</th>
                    <th class="px-4 py-2">{{ __('students.first_name') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('results.average') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('results.graded') }}</th>
                    <th class="px-4 py-2">{{ __('results.decision_label') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="result-{{ $row->student->NumEtu }}" class="border-t border-slate-100">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 font-medium">{{ $row->student->NomEtu }}</td>
                        <td class="px-4 py-2">{{ $row->student->PrenomEtu }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($row->average, 2, ',', ' ') }}</td>
                        <td class="px-4 py-2 text-right">{{ $row->gradedCount }}/{{ $row->examCount }}</td>
                        <td class="px-4 py-2">
                            <span class="rounded px-2 py-0.5 text-xs {{ $row->decision->isAdmitted() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $row->decision->label() }}</span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('students.transcript', ['student' => $row->student->NumEtu, 'year' => $year]) }}" class="text-indigo-700 hover:underline">{{ __('results.details') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">{{ __('students.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
