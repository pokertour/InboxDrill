<?php

namespace App\Jobs;

use App\Models\CampaignRecipient;
use App\Services\CampaignDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeliverCampaignMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 45;

    public function __construct(public int $recipientId) {}

    public function handle(CampaignDelivery $delivery): void
    {
        $recipient = CampaignRecipient::with('campaign')->findOrFail($this->recipientId);
        $row = CampaignRecipient::query()->whereKey($this->recipientId);

        if (! (clone $row)->where('status', 'queued')->update(['status' => 'sending'])) {
            (clone $row)->where('status', 'sending')->update(['status' => 'uncertain']);

            return;
        }

        try {
            $delivery->deliver($recipient);
        } catch (Throwable $error) {
            Log::warning('Campaign delivery error', ['recipient_id' => $recipient->id, 'error_type' => $error::class]);
            $row->update(['status' => 'uncertain']);

            return;
        }

        $row->update(['status' => 'accepted']);
    }

    public function failed(Throwable $error): void
    {
        $row = CampaignRecipient::query()->whereKey($this->recipientId);
        (clone $row)->where('status', 'queued')->update(['status' => 'failed']);
        $row->where('status', 'sending')->update(['status' => 'uncertain']);
    }
}
