<form wire:submit="save" class="mx-auto max-w-3xl space-y-4 rounded-lg bg-white p-6 shadow">
    <h1 class="text-lg font-semibold">{{ __('students.enroll_title') }}</h1>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label for="niveau" class="mb-1 block text-sm font-medium">{{ __('students.level') }}</label>
            <select id="niveau" wire:model="niveau" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="">—</option>
                @foreach ($levels as $level)
                    <option value="{{ $level }}">{{ $level }}</option>
                @endforeach
            </select>
            @error('niveau') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="mention" class="mb-1 block text-sm font-medium">{{ __('classes.mention') }}</label>
            <select id="mention" wire:model="mention" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="">—</option>
                @foreach ($mentions as $mention)
                    <option value="{{ $mention->CodeMention }}">{{ $mention->CodeMention }} — {{ $mention->NomMention }}</option>
                @endforeach
            </select>
            @error('mention') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        @include('livewire.enrollment._student-fields')
    </div>

    <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">{{ __('students.enroll') }}</button>
</form>
