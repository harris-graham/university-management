<?php

declare(strict_types=1);

namespace App\Livewire\Profile;

use App\Domain\Identity\Actions\ChangePassword;
use App\Domain\Identity\Actions\UpdateProfile;
use App\Models\Utilisateur;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
final class EditProfile extends Component
{
    public string $username = '';

    public string $email = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = $this->user();

        $this->username = $user->NomCGU;
        $this->email = $user->Email ?? '';
    }

    public function updateProfile(UpdateProfile $updateProfile): void
    {
        $user = $this->user();

        $this->validate([
            'username' => ['required', 'string', 'max:30', Rule::unique('utilisateur', 'NomCGU')->ignore($user->IdUGU, 'IdUGU')],
            'email' => ['nullable', 'email', 'max:100'],
        ]);

        $updateProfile->handle($user, $this->username, $this->email === '' ? null : $this->email);

        session()->flash('status', __('profile.updated'));
    }

    public function updatePassword(ChangePassword $changePassword): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $changePassword->handle($this->user(), $this->password);

        $this->reset('current_password', 'password', 'password_confirmation');
        session()->flash('password_status', __('profile.password_updated'));
    }

    public function render(): View
    {
        return view('livewire.profile.edit-profile', ['user' => $this->user()]);
    }

    private function user(): Utilisateur
    {
        $user = Auth::user();
        assert($user instanceof Utilisateur);

        return $user;
    }
}
