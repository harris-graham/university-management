<form wire:submit="save" class="mx-auto max-w-md space-y-4 rounded-lg bg-white p-6 shadow">
    <h1 class="text-lg font-semibold">{{ __('students.reenroll_title', ['name' => $student->NomEtu.' '.$student->PrenomEtu]) }}</h1>

    <div>
        <label for="niveau" class="mb-1 block text-sm font-medium">{{ __('students.level') }}</label>
        <select id="niveau" wire:model="niveau" class="w-full rounded border border-slate-300 px-3 py-2">
            @foreach ($levels as $level)
                <option value="{{ $level }}">{{ $level }}</option>
            @endforeach
        </select>
        @error('niveau') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="year" class="mb-1 block text-sm font-medium">{{ __('students.year') }}</label>
        <select id="year" wire:model="year" class="w-full rounded border border-slate-300 px-3 py-2">
            @foreach ($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        @error('year') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">{{ __('students.reenroll') }}</button>
</form>
