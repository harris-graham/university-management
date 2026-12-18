<form wire:submit="login" class="space-y-4">
    <div>
        <label for="username" class="mb-1 block text-sm font-medium">{{ __('auth.username') }}</label>
        <input id="username" type="text" wire:model="username" autocomplete="username" autofocus
               class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none">
        @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="mb-1 block text-sm font-medium">{{ __('auth.password') }}</label>
        <input id="password" type="password" wire:model="password" autocomplete="current-password"
               class="w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none">
        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="w-full rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">
        {{ __('auth.login') }}
    </button>
</form>