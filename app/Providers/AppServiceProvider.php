<?php

namespace App\Providers;

use App\Enums\Role;
use App\Http\Middleware\RequireActiveAccount;
use App\Http\Middleware\RequirePasswordChange;
use App\Models\User;
use App\Services\CampaignDelivery;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CampaignDelivery::class);
    }

    public function boot(): void
    {
        if (parse_url(config('app.url'), PHP_URL_SCHEME) === 'https') {
            URL::forceScheme('https');
        }

        Gate::define('view-workspace', fn (User $user) => $user->active && ! $user->must_change_password && $user->role !== Role::Learner);
        Gate::define('edit-workspace', fn (User $user) => $user->active && ! $user->must_change_password && $user->role->canEdit());
        Gate::define('manage-users', fn (User $user) => $user->active && ! $user->must_change_password && $user->role === Role::Admin);

        Livewire::addPersistentMiddleware([RequireActiveAccount::class, RequirePasswordChange::class]);
    }
}
