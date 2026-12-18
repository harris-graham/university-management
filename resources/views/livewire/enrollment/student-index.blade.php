<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('classes.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; {{ __('classes.title') }}</a>
            <h1 class="text-xl font-semibold">{{ __('students.title', ['class' => $niveau.' '.$mention]) }}</h1>
        </div>
        @if ($canManage)
            <a href="{{ route('students.enroll', ['niveau' => $niveau, 'mention' => $mention]) }}"
               class="rounded bg-indigo-700 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-800">{{ __('students.enroll') }}</a>
        @endif
    </div>

    @if (session('status'))
        <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</p>
    @endif

    <div class="flex flex-wrap items-center gap-4 rounded-lg bg-white p-4 shadow">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('students.search') }}"
               class="w-64 rounded border border-slate-300 px-3 py-2">
        <select wire:model.live="year" class="rounded border border-slate-300 px-3 py-2">
            <option value="">{{ __('students.all_years') }}</option>
            @foreach ($years as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model.live="showExpelled"> {{ __('students.show_expelled') }}
        </label>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('students.number') }}</th>
                    <th class="px-4 py-2">{{ __('students.last_name') }}</th>
                    <th class="px-4 py-2">{{ __('students.first_name') }}</th>
                    <th class="px-4 py-2">{{ __('students.year') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr wire:key="student-{{ $student->NumEtu }}" class="border-t border-slate-100 {{ $student->trashed() ? 'bg-red-50 text-slate-500' : '' }}">
                        <td class="px-4 py-2">{{ $student->NumEtu }}</td>
                        <td class="px-4 py-2 font-medium">{{ $student->NomEtu }}</td>
                        <td class="px-4 py-2">{{ $student->PrenomEtu }}</td>
                        <td class="px-4 py-2">{{ $student->AnneeUniv }} @if ($student->trashed()) <span class="ml-2 rounded bg-red-100 px-2 py-0.5 text-xs text-red-700">{{ __('students.expelled_badge') }}</span> @endif</td>
                        <td class="space-x-3 px-4 py-2 text-right">
                            @if ($canManage)
                                @if ($student->trashed())
                                    <button type="button" wire:click="restore({{ $student->NumEtu }})" class="text-indigo-700 hover:underline">{{ __('students.restore') }}</button>
                                @else
                                    <a href="{{ route('students.edit', $student) }}" class="text-indigo-700 hover:underline">{{ __('students.edit') }}</a>
                                    <a href="{{ route('students.reenroll', $student) }}" class="text-indigo-700 hover:underline">{{ __('students.reenroll') }}</a>
                                    <button type="button" wire:click="expel({{ $student->NumEtu }})" wire:confirm="{{ __('students.confirm_expel') }}"
                                            class="text-red-600 hover:underline">{{ __('students.expel') }}</button>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">{{ __('students.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $students->links() }}
</div>
