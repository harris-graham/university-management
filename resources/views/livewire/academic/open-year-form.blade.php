<form wire:submit="save" class="mx-auto max-w-md space-y-4 rounded-lg bg-white p-6 shadow">
    <h1 class="text-lg font-semibold">{{ __('years.title') }}</h1>
    <p class="text-sm text-slate-500">{{ $current ? __('years.current', ['year' => $current]) : __('classes.no_year') }}</p>

    <div>
        <label for="year" class="mb-1 block text-sm font-medium">{{ __('years.label') }}</label>
        <input id="year" type="text" wire:model="form.year" placeholder="2026-2027" class="w-full rounded border border-slate-300 px-3 py-2">
        @error('form.year') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">
        {{ __('years.submit') }}
    </button>
</form>
