<?php

declare(strict_types=1);

use App\Livewire\Auth\Login;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;

beforeEach(fn () => RateLimiter::clear('jean|127.0.0.1'));

it('redirects guests to the login page', function (): void {
    get(route('dashboard'))->assertRedirect(route('login'));
});

it('shows the login page to guests', function (): void {
    get(route('login'))->assertOk()->assertSee(__('auth.login'));
});

it('logs a user in with valid credentials', function (): void {
    Utilisateur::factory()->create(['NomCGU' => 'jean']);

    $component = Livewire::test(Login::class)
        ->set('username', 'jean')
        ->set('password', 'password')
        ->call('login');

    $component->assertRedirect(route('dashboard'));

    assertAuthenticated();
});

it('rejects a wrong password', function (): void {
    Utilisateur::factory()->create(['NomCGU' => 'jean']);

    Livewire::test(Login::class)
        ->set('username', 'jean')
        ->set('password', 'wrong')
        ->call('login')
        ->assertHasErrors(['username']);

    assertGuest();
});

it('requires both fields', function (): void {
    Livewire::test(Login::class)
        ->call('login')
        ->assertHasErrors(['username' => 'required', 'password' => 'required']);
});

it('never authenticates a password stored in plain text', function (): void {
    Utilisateur::factory()->create(['NomCGU' => 'jean']);
    DB::table('utilisateur')->where('NomCGU', 'jean')->update(['MdpCGU' => 'secret']);

    Livewire::test(Login::class)
        ->set('username', 'jean')
        ->set('password', 'secret')
        ->call('login')
        ->assertHasErrors(['username']);

    assertGuest();
});

it('locks the form after five failed attempts', function (): void {
    Utilisateur::factory()->create(['NomCGU' => 'jean']);
    $component = Livewire::test(Login::class)->set('username', 'jean')->set('password', 'wrong');

    foreach (range(1, 5) as $ignored) {
        $component->call('login');
    }

    $component->set('password', 'password')->call('login')->assertHasErrors(['username']);

    assertGuest();
});

it('keeps authenticated users away from the login page', function (): void {
    actingAs(Utilisateur::factory()->create())
        ->get(route('login'))
        ->assertRedirect();
});
