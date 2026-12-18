<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;

/**
 * Every literal "group.key" passed to __() in the app or in a view must exist in lang/fr.
 *
 * @return array<string, list<string>> key => files using it
 */
function translationKeysInSource(): array
{
    $keys = [];

    foreach ([app_path(), resource_path('views')] as $directory) {
        foreach (File::allFiles($directory) as $file) {
            if (! str_ends_with($file->getFilename(), '.php')) {
                continue;
            }

            preg_match_all("/__\(\s*'([a-z_]+(?:\.[a-z_0-9]+)+)'/", $file->getContents(), $matches);

            foreach ($matches[1] as $key) {
                $keys[$key][] = $file->getRelativePathname();
            }
        }
    }

    return $keys;
}

it('finds the translation keys used by the application', function (): void {
    expect(translationKeysInSource())->not->toBeEmpty();
});

it('has a French string for every literal translation key', function (): void {
    $missing = array_filter(
        translationKeysInSource(),
        fn (string $key): bool => ! Lang::has($key, 'fr'),
        ARRAY_FILTER_USE_KEY,
    );

    expect(array_keys($missing))->toBe([]);
});
