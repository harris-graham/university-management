<div class="space-y-4">
    <div>
        <a href="{{ route('classes.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; {{ __('classes.title') }}</a>
        <h1 class="text-xl font-semibold">{{ __('exams.title', ['class' => $niveau.' '.$mention]) }}</h1>
    </div>

    @if (session('status'))
        <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</p>
    @endif

    <div class="flex items-center gap-3 rounded-lg bg-white p-4 shadow">
        <label for="year" class="text-sm font-medium">{{ __('students.year') }}</label>
        <select id="year" wire:model.live="year" class="rounded border border-slate-300 px-3 py-2">
            @foreach ($years as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
        @error('year') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @if ($canWrite)
        <form wire:submit="schedule" class="grid gap-4 rounded-lg bg-white p-6 shadow md:grid-cols-3">
            <div>
                <label for="subject" class="mb-1 block text-sm font-medium">{{ __('exams.subject') }}</label>
                <select id="subject" wire:model="form.subject" class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="">—</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->CodeMatiere }}">{{ $subject->NomMatiere }}</option>
                    @endforeach
                </select>
                @error('form.subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date" class="mb-1 block text-sm font-medium">{{ __('exams.date') }}</label>
                <input id="date" type="date" wire:model="form.date" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('form.date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">{{ __('exams.schedule') }}</button>
            </div>
        </form>
    @endif

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('exams.subject') }}</th>
                    <th class="px-4 py-2">{{ __('exams.date') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exams as $exam)
                    <tr wire:key="exam-{{ $exam->CodeExam }}" class="border-t border-slate-100">
                        <td class="px-4 py-2 font-medium">{{ $exam->matiere?->NomMatiere }}</td>
                        <td class="px-4 py-2">
                            @if ($editingExam === $exam->CodeExam)
                                <form wire:submit="reschedule" class="flex items-center gap-2">
                                    <input type="date" wire:model="form.date" class="rounded border border-slate-300 px-2 py-1">
                                    <button type="submit" class="text-indigo-700 hover:underline">{{ __('exams.save') }}</button>
                                    <button type="button" wire:click="cancel" class="text-slate-500 hover:underline">{{ __('exams.cancel') }}</button>
                                </form>
                                @error('form.date') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                            @else
                                {{ $exam->DateExam->format('d/m/Y') }}
                            @endif
                        </td>
                        <td class="space-x-3 px-4 py-2 text-right">
                            <a href="{{ route('grades.index', ['exam' => $exam->CodeExam]) }}" class="text-indigo-700 hover:underline">{{ __('exams.grades') }}</a>
                            @if ($canWrite && $editingExam !== $exam->CodeExam)
                                <button type="button" wire:click="edit('{{ $exam->CodeExam }}')" class="text-indigo-700 hover:underline">{{ __('exams.reschedule') }}</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">{{ __('exams.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
