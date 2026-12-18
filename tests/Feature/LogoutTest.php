<?php

declare(strict_types=1);

use App\Models\Utilisateur;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\post;

it('logs the user out and invalidates the session', function (): void {
    actingAs(Utilisateur::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    assertGuest();
});

it('rejects a logout request from a guest', function (): void {
    post(route('logout'))->assertRedirect(route('login'));
});

it('protects the logout route with CSRF verification', function (): void {
    $route = resolve(Router::class)->getRoutes()->match(Request::create('/deconnexion', 'POST'));

    expect($route->gatherMiddleware())->toContain('web')
        ->and(resolve(Router::class)->getMiddlewareGroups()['web'])->toContain(PreventRequestForgery::class);
});
