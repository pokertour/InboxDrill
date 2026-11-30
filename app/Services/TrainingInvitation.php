<?php

namespace App\Services;

use App\Jobs\DeliverCampaignMessage;
use App\Models\Campaign;
use App\Models\TrainingRun;
use App\Models\User;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrainingInvitation
{
    public function queue(int $runId, string $transport, User $sender): void
    {
        DB::transaction(function () use ($runId, $transport, $sender) {
            $run = TrainingRun::lockForUpdate()->findOrFail($runId);
            if ($run->invitation_campaign_id !== null) {
                return;
            }

            $recipients = $run->enrollments()->join('users', 'users.id', '=', 'training_enrollments.user_id')
                ->where('users.active', true)->pluck('users.email')->unique()->values();

            if ($recipients->isEmpty()) {
                throw ValidationException::withMessages(['transport' => __('training.invite_empty')]);
            }

            // Invite participants to the known InboxDrill portal without personalized URLs.
            $url = rtrim(config('app.url'), '/').route('training', absolute: false);
            $campaign = Campaign::create([
                'name' => __('training.invitation', locale: $run->locale).' #'.$run->id,
                'subject' => __('training.invite_subject', locale: $run->locale),
                'body' => __('training.invite_body', ['url' => $url], $run->locale),
                'transport' => $transport,
                'created_by' => $sender->id,
            ]);
            $campaign->forceFill(['launched_at' => now()])->save();

            foreach ($recipients->chunk(250) as $chunk) {
                DB::table('campaign_recipients')->insert($chunk->map(fn ($email) => [
                    'campaign_id' => $campaign->id, 'email' => $email, 'updated_at' => now(),
                ])->values()->all());
            }
            foreach ($campaign->recipients()->pluck('id') as $id) {
                Bus::dispatch((new DeliverCampaignMessage($id))->onConnection('database')->beforeCommit());
            }

            $run->forceFill(['invitation_campaign_id' => $campaign->id])->save();
        });
    }
}
