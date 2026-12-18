<?php

declare(strict_types=1);

use App\Domain\Identity\Enums\Role;

it('maps the legacy role abbreviations', function (string $abbreviation, Role $role): void {
    expect(Role::from($abbreviation))->toBe($role);
})->with([
    ['CSCO', Role::Scolarite],
    ['RM', Role::RespMention],
    ['SCR', Role::Secretaire],
]);

it('has a French label for every role', function (Role $role): void {
    expect($role->label())->not->toBe('roles.'.$role->value)->and($role->label())->toBeString();
})->with(Role::cases());

it('rejects an unknown abbreviation', function (): void {
    Role::from('ADM');
})->throws(ValueError::class);
