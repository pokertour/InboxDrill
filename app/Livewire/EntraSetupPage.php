<?php

namespace App\Livewire;

use App\Services\EntraDirectory;
use App\Services\OpenIdConnect;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class EntraSetupPage extends Component
{
    public function render(EntraDirectory $directory, OpenIdConnect $sso)
    {
        Gate::authorize('manage-users');

        return view('livewire.entra-setup-page', [
            'callback' => $sso->callbackUrl('microsoft'),
            'directoryConfigured' => $directory->enabled(),
            'ssoConfigured' => in_array('microsoft', $sso->providers(), true),
        ]);
    }
}
