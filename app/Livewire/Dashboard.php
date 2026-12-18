<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Domain\Academic\Queries\DashboardQuery;
use App\Models\Utilisateur;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class Dashboard extends Component
{
    public function render(DashboardQuery $dashboard): View
    {
        $user = $this->authenticatedUser();

        return view('livewire.dashboard', [
            'user' => $user,
            'stats' => $dashboard->get($user->CodeMention),
        ]);
    }

    private function authenticatedUser(): Utilisateur
    {
        $user = auth()->user();

        abort_unless($user instanceof Utilisateur, 403);

        return $user;
    }
}
