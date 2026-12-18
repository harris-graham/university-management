<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Identity\Policies\AnneeUnivPolicy;
use App\Domain\Identity\Policies\ControlePolicy;
use App\Domain\Identity\Policies\EtudiantPolicy;
use App\Domain\Identity\Policies\ExamenPolicy;
use App\Domain\Identity\Policies\MatierePolicy;
use App\Models\AnneeUniv;
use App\Models\Controle;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(8));

        Gate::policy(Etudiant::class, EtudiantPolicy::class);
        Gate::policy(Matiere::class, MatierePolicy::class);
        Gate::policy(Examen::class, ExamenPolicy::class);
        Gate::policy(Controle::class, ControlePolicy::class);
        Gate::policy(AnneeUniv::class, AnneeUnivPolicy::class);
    }
}
