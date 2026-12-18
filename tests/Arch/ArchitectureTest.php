<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as RequestFacade;

arch('every app class uses strict types')
    ->expect('App')
    ->toUseStrictTypes();

arch('domain never depends on the HTTP or Livewire layers')
    ->expect('App\Domain')
    ->not->toUse(['App\Http', 'App\Livewire']);

arch('actions are final and have no HTTP knowledge')
    ->expect('App\Domain\*\Actions')
    ->toBeFinal()
    ->not->toUse([Request::class, RequestFacade::class]);

arch('livewire components do not touch the DB facade')
    ->expect('App\Livewire')
    ->not->toUse(DB::class);

arch('no debugging helpers are left behind')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->not->toBeUsed();
