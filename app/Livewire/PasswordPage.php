<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class PasswordPage extends Component
{
    public string $currentPassword = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function save(): void
    {
        $user = auth()->user();
        try {
            $this->validate([
                'currentPassword' => ['required', 'current_password', 'max:72'],
                'password' => ['required', 'different:currentPassword', 'confirmed', Password::min(14), 'max:72', function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail(__('app.password_bytes'));
                    }
                }],
            ]);
        } catch (ValidationException $error) {
            $this->reset('currentPassword', 'password', 'password_confirmation');

            throw $error;
        }

        $updated = $user->newQuery()->whereKey($user->id)->where('password', $user->password)->update([
            'password' => Hash::make($this->password),
            'must_change_password' => false,
            'remember_token' => null,
        ]);

        if (! $updated) {
            $this->reset('currentPassword', 'password', 'password_confirmation');

            throw ValidationException::withMessages(['currentPassword' => __('app.invalid_password')]);
        }

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $user->id)->where('id', '!=', session()->getId())->delete();
        }

        $user->refresh();
        session()->regenerate(true);
        session()->flash('status', __('app.password_saved'));
        $this->reset('currentPassword', 'password', 'password_confirmation');
        $this->redirectRoute('account', navigate: true);
    }

    public function render()
    {
        return view('livewire.password-page');
    }
}
