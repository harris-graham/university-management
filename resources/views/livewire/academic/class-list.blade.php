<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">{{ __('classes.title') }}</h1>
        <p class="text-sm text-slate-500">{{ $year ? __('classes.year', ['year' => $year]) : __('classes.no_year') }}</p>
    </div>

    @if (session('status'))
        <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</p>
    @endif

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('classes.class') }}</th>
                    <th class="px-4 py-2">{{ __('classes.mention') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('classes.students') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classes as $class)
                    <tr wire:key="class-{{ $class->codeNiveau }}-{{ $class->codeMention }}" class="border-t border-slate-100">
                        <td class="px-4 py-2 font-medium">{{ $class->codeNiveau }}</td>
                        <td class="px-4 py-2">{{ $class->nomMention }}</td>
                        <td class="px-4 py-2 text-right">{{ $class->studentCount }}</td>
                        <td class="space-x-3 px-4 py-2 text-right">
                            <a href="{{ route('students.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                               class="text-indigo-700 hover:underline">{{ __('classes.students') }}</a>
                            <a href="{{ route('results.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                               class="text-indigo-700 hover:underline">{{ __('classes.results') }}</a>
                            <a href="{{ route('exams.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                               class="text-indigo-700 hover:underline">{{ __('classes.exams') }}</a>
                            <a href="{{ route('subjects.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                               class="text-indigo-700 hover:underline">{{ __('classes.subjects') }}</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
