<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withSkipPath(__DIR__.'/tests/Arch')
    ->withSkip([
        // Gate always passes the user and the model; policy signatures must stay uniform.
        RemoveUnusedPublicMethodParameterRector::class => [__DIR__.'/app/Domain/Identity/Policies'],
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        earlyReturn: true,
    )
    ->withPhpSets()
    ->withSets([LaravelSetList::LARAVEL_CODE_QUALITY]);
