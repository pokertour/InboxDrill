<?php

namespace App\Services;

use App\Models\CampaignRecipient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class CampaignDelivery
{
    private ?string $graphToken = null;

    private int $graphTokenExpires = 0;

    public function transports(): array
    {
        $transports = [];
        if (config('inboxdrill.smtp_enabled')) {
            $transports[] = 'smtp';
        }

        $graph = config('inboxdrill.graph');

        if (Str::isUuid($graph['tenant'] ?? '') && Str::isUuid($graph['client_id'] ?? '')
            && filled($graph['secret']) && filter_var($graph['sender'], FILTER_VALIDATE_EMAIL)) {
            $transports[] = 'graph';
        }

        return $transports;
    }

    public function deliver(CampaignRecipient $recipient): void
    {
        $campaign = $recipient->campaign;
        if (! in_array($campaign->transport, $this->transports(), true)) {
            throw new RuntimeException('Unavailable campaign transport.');
        }

        if ($campaign->transport === 'smtp') {
            Mail::mailer('smtp')->raw($campaign->body, function ($message) use ($campaign, $recipient) {
                $message->to($recipient->email)->subject($campaign->subject);
            });

            return;
        }

        $settings = config('inboxdrill.graph');
        $sender = rawurlencode($settings['sender']);
        $response = Http::withToken($this->graphToken($settings))
            ->connectTimeout(5)->timeout(15)->withoutRedirecting()
            ->post("https://graph.microsoft.com/v1.0/users/{$sender}/sendMail", [
                'message' => [
                    'subject' => $campaign->subject,
                    'body' => ['contentType' => 'Text', 'content' => $campaign->body],
                    'toRecipients' => [['emailAddress' => ['address' => $recipient->email]]],
                ],
                'saveToSentItems' => true,
            ]);

        if ($response->status() === 401) {
            $this->graphToken = null;
        }

        if ($response->status() !== 202) {
            throw new RuntimeException('Microsoft Graph did not accept the message.');
        }
    }

    private function graphToken(array $settings): string
    {
        if ($this->graphToken && $this->graphTokenExpires > time()) {
            return $this->graphToken;
        }

        $tenant = $settings['tenant'];
        $token = Http::asForm()->acceptJson()->connectTimeout(5)->timeout(10)->withoutRedirecting()
            ->post("https://login.microsoftonline.com/{$tenant}/oauth2/v2.0/token", [
                'grant_type' => 'client_credentials',
                'client_id' => $settings['client_id'],
                'client_secret' => $settings['secret'],
                'scope' => 'https://graph.microsoft.com/.default',
            ])->throw()->json();

        if (! is_string($token['access_token'] ?? null) || $token['access_token'] === '') {
            throw new RuntimeException('Microsoft Graph returned no access token.');
        }

        $this->graphTokenExpires = time() + max(0, (int) ($token['expires_in'] ?? 0) - 60);

        return $this->graphToken = $token['access_token'];
    }
}
