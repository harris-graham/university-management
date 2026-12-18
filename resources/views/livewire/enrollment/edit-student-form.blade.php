<form wire:submit="save" class="mx-auto max-w-3xl space-y-4 rounded-lg bg-white p-6 shadow">
    <h1 class="text-lg font-semibold">{{ __('students.edit_title', ['name' => $student->NomEtu.' '.$student->PrenomEtu]) }}</h1>

    <div class="grid gap-4 md:grid-cols-2">
        @include('livewire.enrollment._student-fields')
    </div>

    <button type="submit" class="rounded bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800">{{ __('students.save') }}</button>
</form>
