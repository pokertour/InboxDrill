<?php

namespace App\Livewire;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\MessageTemplate;
use App\Services\CampaignDelivery;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class DashboardPage extends Component
{
    public function render(CampaignDelivery $delivery)
    {
        Gate::authorize('view-workspace');

        return view('livewire.dashboard-page', [
            'campaignCount' => Campaign::count(),
            'templateCount' => MessageTemplate::count(),
            'acceptedCount' => CampaignRecipient::where('status', 'accepted')->count(),
            'recent' => Campaign::latest('id')->limit(5)->withCount('recipients')->get(),
            'transports' => $delivery->transports(),
        ]);
    }
}
