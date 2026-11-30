<?php

use App\Http\Controllers\SsoController;
use App\Http\Middleware\RedirectLearner;
use App\Http\Middleware\RequireActiveAccount;
use App\Http\Middleware\RequirePasswordChange;
use App\Livewire\AccountPage;
use App\Livewire\CampaignsPage;
use App\Livewire\DashboardPage;
use App\Livewire\EntraSetupPage;
use App\Livewire\GroupsPage;
use App\Livewire\LoginPage;
use App\Livewire\ManageTrainingPage;
use App\Livewire\PasswordPage;
use App\Livewire\TemplatesPage;
use App\Livewire\TrainingPage;
use App\Livewire\TrainingReportPage;
use App\Livewire\UsersPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (Request $request, string $locale) {
    $request->session()->put('locale', $locale);

    return redirect()->back();
})->whereIn('locale', ['fr', 'en'])->name('language');

Route::livewire('/login', LoginPage::class)->middleware('guest')->name('login');

Route::get('/sso/{provider}/start', [SsoController::class, 'start'])
    ->whereIn('provider', ['microsoft', 'oidc'])->middleware(['guest', 'throttle:12,1'])->name('sso.start');
Route::get('/sso/{provider}/callback', [SsoController::class, 'callback'])
    ->whereIn('provider', ['microsoft', 'oidc'])->middleware('throttle:20,1')->name('sso.callback');

Route::middleware(['auth', RequireActiveAccount::class])->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::livewire('/password/change', PasswordPage::class)->name('password.change');

    Route::middleware(RequirePasswordChange::class)->group(function () {
        Route::livewire('/', DashboardPage::class)->middleware(RedirectLearner::class)->name('dashboard');
        Route::livewire('/templates', TemplatesPage::class)->middleware('can:view-workspace')->name('templates');
        Route::livewire('/campaigns', CampaignsPage::class)->middleware('can:view-workspace')->name('campaigns');
        Route::livewire('/training', TrainingPage::class)->name('training');
        Route::livewire('/admin/training', ManageTrainingPage::class)->middleware('can:manage-users')->name('training.manage');
        Route::livewire('/admin/training/reports', TrainingReportPage::class)->middleware('can:manage-users')->name('training.reports');
        Route::livewire('/admin/entra', EntraSetupPage::class)->middleware('can:manage-users')->name('entra.setup');
        Route::livewire('/admin/groups', GroupsPage::class)->middleware('can:manage-users')->name('groups');
        Route::livewire('/account', AccountPage::class)->name('account');
        Route::livewire('/users', UsersPage::class)->middleware('can:manage-users')->name('users');
        Route::post('/sso/{provider}/link', [SsoController::class, 'link'])
            ->whereIn('provider', ['microsoft', 'oidc'])->middleware('throttle:12,1')->name('sso.link');
    });
});
