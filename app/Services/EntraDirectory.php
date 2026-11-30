<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class EntraDirectory
{
    public function enabled(): bool
    {
        return Str::isUuid(config('inboxdrill.directory.tenant') ?? '')
            && Str::isUuid(config('inboxdrill.directory.client_id') ?? '')
            && filled(config('inboxdrill.directory.secret'));
    }

    public function people(DirectoryImport $import, ?string $group = null): array
    {
        if (! $this->enabled() || ($group !== null && ! Str::isUuid($group))) {
            throw new RuntimeException('Invalid Entra directory configuration.');
        }

        $deadline = microtime(true) + 25;
        $config = config('inboxdrill.directory');
        $token = Http::asForm()->connectTimeout(3)->timeout(8)->withoutRedirecting()
            ->post('https://login.microsoftonline.com/'.$config['tenant'].'/oauth2/v2.0/token', [
                'grant_type' => 'client_credentials', 'scope' => 'https://graph.microsoft.com/.default',
                'client_id' => $config['client_id'], 'client_secret' => $config['secret'],
            ])->throw()->json('access_token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Entra returned no access token.');
        }

        $path = $group === null ? '/v1.0/users' : '/v1.0/groups/'.$group.'/members/microsoft.graph.user';
        $url = 'https://graph.microsoft.com'.$path.'?'.http_build_query([
            '$select' => 'displayName,mail,userPrincipalName,accountEnabled,userType',
            '$top' => 100,
            '$count' => 'true',
        ]);
        $client = Http::withToken($token)->acceptJson()->withHeaders(['ConsistencyLevel' => 'eventual'])
            ->connectTimeout(3)->timeout(8)->withoutRedirecting();
        $rows = [];

        for ($page = 0; $url && $page < 15 && microtime(true) < $deadline; $page++) {
            $parts = parse_url($url);
            if (($parts['scheme'] ?? null) !== 'https' || ($parts['host'] ?? null) !== 'graph.microsoft.com'
                || ($parts['path'] ?? null) !== $path || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                throw new RuntimeException('Unexpected directory pagination URL.');
            }

            $payload = $client->get($url)->throw()->json();
            if (! is_array($payload['value'] ?? null)) {
                throw new RuntimeException('Invalid directory response.');
            }
            foreach ($payload['value'] as $person) {
                if (($person['userType'] ?? null) !== 'Member' || ($person['accountEnabled'] ?? false) !== true) {
                    continue;
                }

                $row = $import->normalize($person['displayName'] ?? null, $person['mail'] ?? $person['userPrincipalName'] ?? null);
                if ($row) {
                    $rows[$row['email']] = $row;
                }
            }
            if (count($rows) > DirectoryImport::LIMIT) {
                throw new RuntimeException('Directory import limit exceeded.');
            }
            $url = $payload['@odata.nextLink'] ?? null;
        }

        if ($url) {
            throw new RuntimeException('Directory pagination limit exceeded.');
        }

        return array_values($rows);
    }
}
