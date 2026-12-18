<?php

declare(strict_types=1);

use App\Livewire\Profile\EditProfile;
use App\Models\Utilisateur;
use Livewire\Livewire;

use function Pest\Laravel\get;

it('requires authentication', function (): void {
    get(route('profile'))->assertRedirect(route('login'));
});

it('prefills the form with the current profile', function (): void {
    $user = Utilisateur::factory()->create(['NomCGU' => 'jean', 'Email' => 'jean@example.com']);

    Livewire::actingAs($user)->test(EditProfile::class)
        ->assertSet('username', 'jean')
        ->assertSet('email', 'jean@example.com');
});

it('updates the username and email', function (): void {
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('username', 'nouveau')
        ->set('email', 'nouveau@example.com')
        ->call('updateProfile')
        ->assertHasNoErrors();

    $user->refresh();

    expect($user->NomCGU)->toBe('nouveau')->and($user->Email)->toBe('nouveau@example.com');
});

it('clears the email when the field is left empty', function (): void {
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('email', '')
        ->call('updateProfile')
        ->assertHasNoErrors();

    expect($user->refresh()->Email)->toBeNull();
});

it('rejects a username already taken by someone else', function (): void {
    Utilisateur::factory()->create(['NomCGU' => 'pris']);
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('username', 'pris')
        ->call('updateProfile')
        ->assertHasErrors(['username']);
});

it('lets the user keep their own username', function (): void {
    $user = Utilisateur::factory()->create(['NomCGU' => 'jean']);

    Livewire::actingAs($user)->test(EditProfile::class)
        ->call('updateProfile')
        ->assertHasNoErrors();
});

it('changes the password when the current one is correct', function (): void {
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('current_password', 'password')
        ->set('password', 'new-password-123')
        ->set('password_confirmation', 'new-password-123')
        ->call('updatePassword')
        ->assertHasNoErrors();

    expect(Hash::check('new-password-123', $user->refresh()->MdpCGU))->toBeTrue();
});

it('refuses a password change with a wrong current password', function (): void {
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('current_password', 'not-it')
        ->set('password', 'new-password-123')
        ->set('password_confirmation', 'new-password-123')
        ->call('updatePassword')
        ->assertHasErrors(['current_password']);
});

it('refuses an unconfirmed or short new password', function (): void {
    $user = Utilisateur::factory()->create();

    Livewire::actingAs($user)->test(EditProfile::class)
        ->set('current_password', 'password')
        ->set('password', 'short')
        ->set('password_confirmation', 'different')
        ->call('updatePassword')
        ->assertHasErrors(['password']);
});
