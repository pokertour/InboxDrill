<?php

namespace App\Livewire;

use App\Services\OpenIdConnect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class LoginPage extends Component
{
    public string $email = '';

    public string $password = '';

    public function login(): void
    {
        abort_if(Auth::check(), 403);
        try {
            $data = $this->validate(['email' => 'required|email:rfc|max:254', 'password' => 'required|string|max:72']);
        } catch (ValidationException $error) {
            $this->reset('password');

            throw $error;
        }
        $email = Str::lower($data['email']);
        $ipKey = 'login-ip:'.request()->ip();
        $accountKey = 'login-account:'.hash('sha256', $email);

        if (RateLimiter::tooManyAttempts($ipKey, 25) || RateLimiter::tooManyAttempts($accountKey, 8)) {
            $this->reset('password');
            throw ValidationException::withMessages(['email' => __('app.login_limited')]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $data['password'], 'active' => true])) {
            RateLimiter::hit($ipKey, 60);
            RateLimiter::hit($accountKey, 60);
            $this->reset('password');
            throw ValidationException::withMessages(['email' => __('app.login_error')]);
        }

        RateLimiter::clear($accountKey);
        session()->regenerate();
        $this->reset('password');

        if (Auth::user()->must_change_password) {
            $this->redirectRoute('password.change', navigate: true);
        } else {
            $this->redirectIntended(route('dashboard'), navigate: true);
        }
    }

    public function render(OpenIdConnect $oidc)
    {
        return view('livewire.login-page', ['providers' => $oidc->providers()]);
    }
}
