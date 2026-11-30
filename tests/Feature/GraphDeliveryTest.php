<?php

namespace Tests\Feature;

use App\Jobs\DeliverCampaignMessage;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GraphDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_graph_uses_the_configured_sender_and_preserves_uncertain_status(): void
    {
        config(['inboxdrill.graph' => [
            'tenant' => '097b2e15-fc7b-4451-aac1-9c5f11e0b8a3',
            'client_id' => 'c4b8a9ef-385f-4362-a536-a73c232b4bad',
            'secret' => 'client-secret',
            'sender' => 'sender@example.com',
        ]]);
        Http::preventStrayRequests();
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'graph-token', 'expires_in' => 3600]),
            'graph.microsoft.com/v1.0/users/sender%40example.com/sendMail' => Http::sequence()->push('', 202)->push('', 503),
        ]);

        $campaign = Campaign::create([
            'created_by' => User::factory()->create()->id,
            'name' => 'Monthly news',
            'subject' => 'News',
            'body' => 'Plain text',
            'transport' => 'graph',
        ]);
        $first = $campaign->recipients()->create(['email' => 'one@example.com']);
        $second = $campaign->recipients()->create(['email' => 'two@example.com']);

        app()->call([new DeliverCampaignMessage($first->id), 'handle']);
        app()->call([new DeliverCampaignMessage($second->id), 'handle']);
        app()->call([new DeliverCampaignMessage($second->id), 'handle']);

        $this->assertSame('accepted', $first->fresh()->status);
        $this->assertSame('uncertain', $second->fresh()->status);
        Http::assertSentCount(3);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer graph-token')
            && $request['message']['toRecipients'] === [['emailAddress' => ['address' => 'one@example.com']]]);
    }
}
