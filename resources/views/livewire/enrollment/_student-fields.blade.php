@php
    $input = 'w-full rounded border border-slate-300 px-3 py-2';
@endphp

<div>
    <label for="lastName" class="mb-1 block text-sm font-medium">{{ __('students.last_name') }}</label>
    <input id="lastName" type="text" wire:model="form.lastName" class="{{ $input }}">
    @error('form.lastName') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="firstName" class="mb-1 block text-sm font-medium">{{ __('students.first_name') }}</label>
    <input id="firstName" type="text" wire:model="form.firstName" class="{{ $input }}">
    @error('form.firstName') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="birthDate" class="mb-1 block text-sm font-medium">{{ __('students.birth_date') }}</label>
    <input id="birthDate" type="date" wire:model="form.birthDate" class="{{ $input }}">
    @error('form.birthDate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="nationalId" class="mb-1 block text-sm font-medium">{{ __('students.national_id') }}</label>
    <input id="nationalId" type="text" wire:model="form.nationalId" inputmode="numeric" class="{{ $input }}">
    @error('form.nationalId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="sex" class="mb-1 block text-sm font-medium">{{ __('students.sex_label') }}</label>
    <select id="sex" wire:model="form.sex" class="{{ $input }}">
        <option value="">—</option>
        @foreach (\App\Domain\Enrollment\Enums\Sexe::cases() as $case)
            <option value="{{ $case->value }}">{{ $case->label() }}</option>
        @endforeach
    </select>
    @error('form.sex') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="nationality" class="mb-1 block text-sm font-medium">{{ __('students.nationality_label') }}</label>
    <select id="nationality" wire:model="form.nationality" class="{{ $input }}">
        @foreach (\App\Domain\Enrollment\Enums\Nationalite::cases() as $case)
            <option value="{{ $case->value }}">{{ $case->label() }}</option>
        @endforeach
    </select>
    @error('form.nationality') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="phone" class="mb-1 block text-sm font-medium">{{ __('students.phone') }}</label>
    <input id="phone" type="text" wire:model="form.phone" class="{{ $input }}">
    @error('form.phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label for="email" class="mb-1 block text-sm font-medium">{{ __('students.email') }}</label>
    <input id="email" type="email" wire:model="form.email" class="{{ $input }}">
    @error('form.email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div class="md:col-span-2">
    <label for="address" class="mb-1 block text-sm font-medium">{{ __('students.address') }}</label>
    <input id="address" type="text" wire:model="form.address" class="{{ $input }}">
    @error('form.address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
