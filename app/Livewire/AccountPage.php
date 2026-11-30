<?php

namespace App\Livewire;

use App\Services\OpenIdConnect;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class AccountPage extends Component
{
    public function render(OpenIdConnect $oidc)
    {
        return view('livewire.account-page', [
            'providers' => $oidc->providers(),
            'linked' => DB::table('sso_identities')->where('user_id', auth()->id())->pluck('provider')->all(),
        ]);
    }
}
