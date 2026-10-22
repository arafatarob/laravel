<?php

namespace App\Services\Social;

use App\Models\SocialAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SocialTokenRefreshService
{
    public function validAccessToken(SocialAccount $account): string
    {
        if (! is_string($account->access_token) || $account->access_token === '') {
            throw new RuntimeException("The {$account->platform} access token is missing.");
        }

        if (! $account->access_token_expires_at || $account->access_token_expires_at->isAfter(now()->addMinutes(5))) {
            return $account->access_token;
        }

        if (! in_array($account->platform, ['tiktok', 'youtube', 'twitter', 'pinterest'], true)
            || ! is_string($account->refresh_token)
            || $account->refresh_token === '') {
            $account->forceFill(['status' => 'reauth_required'])->save();

            throw new RuntimeException("The {$account->platform} access token expired. Reconnect this account.");
        }

        $configuration = match ($account->platform) {
            'tiktok' => [
                'url' => rtrim(config('services.tiktok.base_url'), '/').'/v2/oauth/token/',
                'client_id' => config('services.tiktok.client_key'),
                'client_secret' => config('services.tiktok.client_secret'),
                'refresh_field' => 'refresh_token',
                'payload' => ['grant_type' => 'refresh_token'],
                'basic_auth' => false,
                'form' => true,
            ],
            'youtube' => [
                'url' => 'https://oauth2.googleapis.com/token',
                'client_id' => config('services.youtube.client_id'),
                'client_secret' => config('services.youtube.client_secret'),
                'refresh_field' => 'refresh_token',
                'payload' => ['grant_type' => 'refresh_token'],
                'basic_auth' => false,
                'form' => true,
            ],
            'twitter' => [
                'url' => 'https://api.twitter.com/2/oauth2/token',
                'client_id' => config('services.twitter.client_id'),
                'client_secret' => config('services.twitter.client_secret'),
                'refresh_field' => 'refresh_token',
                'payload' => ['grant_type' => 'refresh_token', 'client_id' => config('services.twitter.client_id')],
                'basic_auth' => filled(config('services.twitter.client_secret')),
                'form' => true,
            ],
            'pinterest' => [
                'url' => 'https://api.pinterest.com/v5/oauth/token',
                'client_id' => config('services.pinterest.app_id'),
                'client_secret' => config('services.pinterest.app_secret'),
                'refresh_field' => 'refresh_token',
                'payload' => ['grant_type' => 'refresh_token'],
                'basic_auth' => true,
                'form' => true,
            ],
        };

        if (! is_string($configuration['client_id']) || $configuration['client_id'] === '') {
            throw new RuntimeException(ucfirst($account->platform).' OAuth credentials are not configured for token refresh.');
        }

        $request = Http::acceptJson()->timeout(30);

        if ($configuration['form']) {
            $request->asForm();
        }

        if ($configuration['basic_auth']) {
            if (! is_string($configuration['client_secret']) || $configuration['client_secret'] === '') {
                throw new RuntimeException(ucfirst($account->platform).' OAuth credentials are not configured for token refresh.');
            }

            $request->withBasicAuth($configuration['client_id'], $configuration['client_secret']);
        }

        $payload = [
            ...$configuration['payload'],
            ($account->platform === 'tiktok' ? 'client_key' : 'client_id') => $configuration['client_id'],
            ...($account->platform === 'tiktok' && is_string($configuration['client_secret'])
                ? ['client_secret' => $configuration['client_secret']]
                : []),
            $configuration['refresh_field'] => $account->refresh_token,
        ];
        $response = $request->post($configuration['url'], $payload);
        $accessToken = $response->json('access_token');
        $refreshToken = $response->json('refresh_token');

        if (! $response->successful()) {
            if ($response->json('error') === 'invalid_grant') {
                $account->forceFill(['status' => 'reauth_required'])->save();
            }

            $response->throw();
        }

        if (! is_string($accessToken)) {
            $account->forceFill(['status' => 'reauth_required'])->save();

            throw new RuntimeException(ucfirst($account->platform).' could not refresh this account. Reconnect it and try again.');
        }

        $refreshToken = $response->json('refresh_token');
        $account->forceFill([
            'access_token' => $accessToken,
            'refresh_token' => is_string($refreshToken) ? $refreshToken : $account->refresh_token,
            'access_token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 0)),
            'refresh_token_expires_at' => $response->json('refresh_expires_in')
                ? now()->addSeconds((int) $response->json('refresh_expires_in'))
                : $account->refresh_token_expires_at,
            'scopes' => explode($account->platform === 'tiktok' || $account->platform === 'pinterest' ? ',' : ' ', (string) $response->json('scope', implode($account->platform === 'tiktok' || $account->platform === 'pinterest' ? ',' : ' ', $account->scopes ?? []))),
            'status' => 'connected',
        ])->save();

        return $account->access_token;
    }
}
