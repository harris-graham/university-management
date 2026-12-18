<x-layouts.app>
    <h1 class="text-xl font-semibold">{{ __('app.dashboard') }}</h1>
    <p class="mt-2 text-slate-600">{{ __('app.welcome', ['name' => auth()->user()->NomCGU]) }}</p>
</x-layouts.app>