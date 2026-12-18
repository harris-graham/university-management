<?php

declare(strict_types=1);

use App\Domain\Identity\Actions\HashLegacyPasswords;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

it('hashes plain-text passwords and leaves hashed ones alone', function (): void {
    $hashed = Utilisateur::factory()->create(['NomCGU' => 'deja']);
    $plain = Utilisateur::factory()->create(['NomCGU' => 'ancien']);
    DB::table('utilisateur')->where('IdUGU', $plain->IdUGU)->update(['MdpCGU' => 'motdepasse']);
    $before = DB::table('utilisateur')->where('IdUGU', $hashed->IdUGU)->value('MdpCGU');

    $count = (new HashLegacyPasswords)->handle();

    expect($count)->toBe(1)
        ->and(DB::table('utilisateur')->where('IdUGU', $hashed->IdUGU)->value('MdpCGU'))->toBe($before)
        ->and(Hash::check('motdepasse', Utilisateur::query()->findOrFail($plain->IdUGU)->MdpCGU))->toBeTrue();
});

it('lets a migrated user log in with the old password', function (): void {
    $user = Utilisateur::factory()->create(['NomCGU' => 'ancien']);
    DB::table('utilisateur')->where('IdUGU', $user->IdUGU)->update(['MdpCGU' => 'motdepasse']);

    expect(Artisan::call('utilisateur:hash-passwords'))->toBe(0)->and(Artisan::output())->toContain('1 password(s) hashed.');

    expect(Auth::attempt(['NomCGU' => 'ancien', 'password' => 'motdepasse']))->toBeTrue();
});

it('is idempotent', function (): void {
    $user = Utilisateur::factory()->create();
    DB::table('utilisateur')->where('IdUGU', $user->IdUGU)->update(['MdpCGU' => 'motdepasse']);

    (new HashLegacyPasswords)->handle();

    expect((new HashLegacyPasswords)->handle())->toBe(0);
});
