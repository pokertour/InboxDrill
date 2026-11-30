<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OpenIdConnect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Throwable;

class SsoController
{
    public function start(Request $request, string $provider, OpenIdConnect $oidc): RedirectResponse
    {
        return $this->begin($request, $provider, $oidc);
    }

    public function link(Request $request, string $provider, OpenIdConnect $oidc): RedirectResponse
    {
        $data = $request->validate(['current_password' => ['required', 'string', 'max:72']]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages(['current_password' => __('app.invalid_password')]);
        }

        return $this->begin($request, $provider, $oidc, $request->user()->id);
    }

    public function callback(Request $request, string $provider, OpenIdConnect $oidc): RedirectResponse
    {
        $flow = $request->session()->pull('oidc_flow');
        $account = $flow['account'] ?? null;
        $state = $request->query('state');
        $code = $request->query('code');

        try {
            abort_unless(is_array($flow) && $flow['provider'] === $provider && $flow['expires'] >= time(), 400);
            abort_unless(is_string($state) && hash_equals($flow['state'], $state) && is_string($code) && strlen($code) <= 4096, 400);
            abort_unless(Auth::id() === $account, 400);

            $identity = $oidc->identity($provider, $code, $flow);
            $match = DB::table('sso_identities')->where('provider', $provider)->where('identity_hash', $identity);

            if ($account !== null) {
                abort_if(! $request->user()->active || $request->user()->must_change_password, 403);
                $inserted = DB::table('sso_identities')->insertOrIgnore([
                    'provider' => $provider,
                    'identity_hash' => $identity,
                    'user_id' => $account,
                ]);
                abort_unless($inserted || (int) $match->value('user_id') === $account, 409);

                return redirect()->route('account')->with('status', __('app.sso_linked'));
            }

            $user = User::find($match->value('user_id'));
            abort_unless($user && $user->active && ! $user->must_change_password, 403);
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        } catch (Throwable) {
            return $this->failed();
        }
    }

    private function begin(Request $request, string $provider, OpenIdConnect $oidc, ?int $account = null): RedirectResponse
    {
        try {
            [$url, $flow] = $oidc->authorization($provider);
            $request->session()->put('oidc_flow', $flow + ['account' => $account]);

            return redirect()->away($url);
        } catch (Throwable) {
            return $this->failed();
        }
    }

    private function failed(): RedirectResponse
    {
        return redirect()->route(Auth::check() ? 'account' : 'login')->withErrors(['sso' => __('app.sso_error')]);
    }
}
