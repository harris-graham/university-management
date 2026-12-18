<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <header class="bg-indigo-700 text-white shadow">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold">{{ __('app.name') }}</a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('classes.index') }}" class="hover:underline">{{ __('classes.title') }}</a>
                @can('create', \App\Models\AnneeUniv::class)
                    <a href="{{ route('years.create') }}" class="hover:underline">{{ __('years.title') }}</a>
                @endcan
                <a href="{{ route('profile') }}" class="hover:underline">
                    {{ auth()->user()->NomCGU }}
                    <span class="opacity-75">({{ auth()->user()->role()->label() }})</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded bg-indigo-800 px-3 py-1 hover:bg-indigo-900">
                        {{ __('auth.logout') }}
                    </button>
                </form>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl p-4">
        {{ $slot }}
    </main>
</body>
</html>