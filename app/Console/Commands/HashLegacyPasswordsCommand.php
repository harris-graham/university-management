<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Identity\Actions\HashLegacyPasswords;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('utilisateur:hash-passwords')]
#[Description('Hash every legacy plain-text password in the utilisateur table')]
final class HashLegacyPasswordsCommand extends Command
{
    public function handle(HashLegacyPasswords $hashLegacyPasswords): int
    {
        $count = $hashLegacyPasswords->handle();

        $this->info("{$count} password(s) hashed.");

        return self::SUCCESS;
    }
}
