<div class="grid gap-6 md:grid-cols-2">
    <form wire:submit="updateProfile" class="space-y-4 rounded-lg bg-white p-6 shadow">
        <h2 class="text-lg font-semibold">{{ __('profile.title') }}</h2>
        <p class="text-sm text-slate-500">{{ $user->role()->label() }}</p>

        @if (session('status'))
            <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        <div>
            <label for="username" class="mb-1 block text-sm font-medium">{{ __('auth.username') }}</label>
            <input id="username" type="text" wire:model="username" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium">{{ __('profile.email') }}</label>
            <input id="email" type="email" wire:model="email" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">
            {{ __('profile.save') }}
        </button>
    </form>

    <form wire:submit="updatePassword" class="space-y-4 rounded-lg bg-white p-6 shadow">
        <h2 class="text-lg font-semibold">{{ __('profile.password_title') }}</h2>

        @if (session('password_status'))
            <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('password_status') }}</p>
        @endif

        <div>
            <label for="current_password" class="mb-1 block text-sm font-medium">{{ __('profile.current_password') }}</label>
            <input id="current_password" type="password" wire:model="current_password" autocomplete="current-password"
                   class="w-full rounded border border-slate-300 px-3 py-2">
            @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="new_password" class="mb-1 block text-sm font-medium">{{ __('profile.new_password') }}</label>
            <input id="new_password" type="password" wire:model="password" autocomplete="new-password"
                   class="w-full rounded border border-slate-300 px-3 py-2">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">{{ __('profile.confirm_password') }}</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password"
                   class="w-full rounded border border-slate-300 px-3 py-2">
        </div>

        <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">
            {{ __('profile.change_password') }}
        </button>
    </form>
</div>