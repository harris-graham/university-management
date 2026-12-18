<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-semibold">{{ __('app.dashboard') }}</h1>
            <p class="text-slate-600">{{ __('app.welcome', ['name' => $user->NomCGU]) }}</p>
        </div>
        <p class="text-sm text-slate-500">{{ $stats->year ? __('classes.year', ['year' => $stats->year]) : __('classes.no_year') }}</p>
    </div>

    <dl class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="rounded-lg bg-white p-4 shadow">
            <dt class="text-sm text-slate-500">{{ __('dashboard.classes') }}</dt>
            <dd class="text-2xl font-semibold">{{ $stats->classes->count() }}</dd>
        </div>
        <div class="rounded-lg bg-white p-4 shadow">
            <dt class="text-sm text-slate-500">{{ __('dashboard.students') }}</dt>
            <dd class="text-2xl font-semibold">{{ $stats->studentCount }}</dd>
        </div>
        <div class="rounded-lg bg-white p-4 shadow">
            <dt class="text-sm text-slate-500">{{ __('dashboard.exams') }}</dt>
            <dd class="text-2xl font-semibold">{{ $stats->examCount }}</dd>
        </div>
        <div class="rounded-lg bg-white p-4 shadow">
            <dt class="text-sm text-slate-500">{{ __('dashboard.missing_grades') }}</dt>
            <dd class="text-2xl font-semibold {{ $stats->missingGrades > 0 ? 'text-amber-600' : '' }}">{{ $stats->missingGrades }}</dd>
        </div>
    </dl>

    <div class="flex flex-wrap gap-3">
        @can('create', \App\Models\Etudiant::class)
            <a href="{{ route('students.enroll') }}" class="rounded bg-indigo-700 px-4 py-2 text-sm text-white hover:bg-indigo-800">{{ __('dashboard.enroll') }}</a>
        @endcan
        @can('create', \App\Models\AnneeUniv::class)
            <a href="{{ route('years.create') }}" class="rounded bg-white px-4 py-2 text-sm text-indigo-700 shadow hover:bg-slate-50">{{ __('dashboard.open_year') }}</a>
        @endcan
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($stats->classes as $class)
            <div wire:key="card-{{ $class->codeNiveau }}-{{ $class->codeMention }}" class="rounded-lg bg-white p-4 shadow">
                <a href="{{ route('students.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                   class="text-2xl font-bold text-indigo-700 hover:underline">{{ $class->codeNiveau }} {{ $class->codeMention }}</a>
                <p class="text-sm text-slate-500">{{ $class->nomMention }}</p>
                <p class="mt-2 text-sm">{{ __('dashboard.student_count', ['count' => $class->studentCount]) }}</p>
                <a href="{{ route('results.index', ['niveau' => $class->codeNiveau, 'mention' => $class->codeMention]) }}"
                   class="mt-2 inline-block text-sm text-indigo-700 hover:underline">{{ __('classes.results') }}</a>
            </div>
        @empty
            <p class="text-sm text-slate-500">{{ __('dashboard.no_classes') }}</p>
        @endforelse
    </div>
</div>
