<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('classes.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; {{ __('classes.title') }}</a>
            <h1 class="text-xl font-semibold">{{ __('subjects.title', ['class' => $niveau.' '.$mention]) }}</h1>
        </div>
        @if ($canWrite)
            <button type="button" wire:click="create" class="rounded bg-indigo-700 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-800">
                {{ __('subjects.add') }}
            </button>
        @endif
    </div>

    @if (session('status'))
        <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</p>
    @endif

    @if ($showForm)
        <form wire:submit="save" class="grid gap-4 rounded-lg bg-white p-6 shadow md:grid-cols-3">
            <div>
                <label for="code" class="mb-1 block text-sm font-medium">{{ __('subjects.code') }}</label>
                <input id="code" type="text" wire:model="form.code" @disabled($form->editing)
                       class="w-full rounded border border-slate-300 px-3 py-2 disabled:bg-slate-100">
                @error('form.code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="name" class="mb-1 block text-sm font-medium">{{ __('subjects.name') }}</label>
                <input id="name" type="text" wire:model="form.name" class="w-full rounded border border-slate-300 px-3 py-2">
                @error('form.name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="coefficient" class="mb-1 block text-sm font-medium">{{ __('subjects.coefficient') }}</label>
                <input id="coefficient" type="number" min="1" max="9" wire:model="form.coefficient"
                       class="w-full rounded border border-slate-300 px-3 py-2">
                @error('form.coefficient') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-2 md:col-span-3">
                <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">{{ __('subjects.save') }}</button>
                <button type="button" wire:click="cancel" class="rounded border border-slate-300 px-4 py-2">{{ __('subjects.cancel') }}</button>
            </div>
        </form>
    @endif

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-2">{{ __('subjects.code') }}</th>
                    <th class="px-4 py-2">{{ __('subjects.name') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('subjects.coefficient') }}</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $subject)
                    <tr wire:key="subject-{{ $subject->CodeMatiere }}" class="border-t border-slate-100">
                        <td class="px-4 py-2 font-medium">{{ $subject->CodeMatiere }}</td>
                        <td class="px-4 py-2">{{ $subject->NomMatiere }}</td>
                        <td class="px-4 py-2 text-right">{{ $subject->CoeffMatiere }}</td>
                        <td class="space-x-3 px-4 py-2 text-right">
                            @if ($canWrite)
                                <button type="button" wire:click="edit('{{ $subject->CodeMatiere }}')" class="text-indigo-700 hover:underline">{{ __('subjects.edit') }}</button>
                                <button type="button" wire:click="delete('{{ $subject->CodeMatiere }}')"
                                        wire:confirm="{{ __('subjects.confirm_delete') }}" class="text-red-600 hover:underline">{{ __('subjects.delete') }}</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">{{ __('subjects.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
