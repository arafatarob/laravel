<?php

namespace App\Http\Controllers;

use App\Models\SocialAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SocialOAuthController extends Controller
{
    public function redirectMeta(Request $request): RedirectResponse
    {
        $appId = config('services.meta.app_id');

        abort_unless(is_string($appId) && $appId !== '', 503, 'Configure META_APP_ID before connecting Facebook or Instagram.');

        $state = Str::random(48);
        $request->session()->put('oauth.meta.state', $state);
        $version = config('services.meta.graph_version');
        $redirectUri = route('social-accounts.meta.callback');

        return redirect()->away('https://www.facebook.com/'.$version.'/dialog/oauth?'.http_build_query([
            'client_id' => $appId,
            'redirect_uri' => $redirectUri,
            'state' => $state,
            'scope' => implode(',', [
                'pages_show_list',
                'pages_read_engagement',
                'pages_manage_posts',
                'instagram_basic',
                'instagram_content_publish',
            ]),
            'response_type' => 'code',
        ]));
    }

    public function callbackMeta(Request $request): RedirectResponse
    {
        $this->validateState($request, 'meta');
        $request->session()->forget('oauth.meta.state');

        if ($request->filled('error')) {
            return redirect()->route('social-accounts.index')
                ->withErrors(['account' => 'Meta authorization was cancelled or denied.']);
        }

        $validated = $request->validate(['code' => ['required', 'string', 'max:4096']]);
        $appId = config('services.meta.app_id');
        $appSecret = config('services.meta.app_secret');

        abort_unless(is_string($appId) && $appId !== '' && is_string($appSecret) && $appSecret !== '', 503);

        $baseUrl = 'https://graph.facebook.com/'.config('services.meta.graph_version');
        $tokenResponse = Http::acceptJson()->timeout(30)->get($baseUrl.'/oauth/access_token', [
            'client_id' => $appId,
            'client_secret' => $appSecret,
            'redirect_uri' => route('social-accounts.meta.callback'),
            'code' => $validated['code'],
        ]);

        if (! $tokenResponse->successful() || ! is_string($tokenResponse->json('access_token'))) {
            throw new RuntimeException('Meta could not exchange the authorization code for an access token.');
        }

        $shortLivedToken = $tokenResponse->json('access_token');
        $longTokenResponse = Http::acceptJson()->timeout(30)->get($baseUrl.'/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => $appId,
            'client_secret' => $appSecret,
            'fb_exchange_token' => $shortLivedToken,
        ]);

        if (! $longTokenResponse->successful() || ! is_string($longLivedToken = $longTokenResponse->json('access_token'))) {
            throw new RuntimeException('Meta could not exchange the short-lived access token.');
        }

        $pagesResponse = Http::withToken($longLivedToken)
            ->acceptJson()
            ->timeout(30)
            ->get($baseUrl.'/me/accounts', [
                'fields' => 'id,name,access_token,instagram_business_account{id,username}',
                'limit' => 100,
            ]);

        if (! $pagesResponse->successful() || ! is_array($pages = $pagesResponse->json('data'))) {
            throw new RuntimeException('Meta could not retrieve the pages available to this user.');
        }

        if ($pages === []) {
            return redirect()->route('social-accounts.index')
                ->withErrors(['account' => 'No Facebook Pages were returned for this Meta account.']);
        }

        foreach ($pages as $page) {
            if (! is_string($page['id'] ?? null) || ! is_string($page['access_token'] ?? null)) {
                continue;
            }

            $pageAccount = SocialAccount::query()->updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'platform' => 'facebook',
                    'platform_account_id' => $page['id'],
                ],
                [
                    'account_type' => 'page',
                    'provider_user_id' => null,
                    'display_name' => $page['name'] ?? 'Facebook Page',
                    'access_token' => $page['access_token'],
                    'refresh_token' => null,
                    'scopes' => ['pages_show_list', 'pages_read_engagement', 'pages_manage_posts'],
                    'access_token_expires_at' => null,
                    'status' => 'connected',
                    'metadata' => ['source' => 'meta_oauth'],
                ],
            );

            $instagram = $page['instagram_business_account'] ?? null;

            if (is_array($instagram) && is_string($instagram['id'] ?? null)) {
                SocialAccount::query()->updateOrCreate(
                    [
                        'user_id' => $request->user()->id,
                        'platform' => 'instagram',
                        'platform_account_id' => $instagram['id'],
                    ],
                    [
                        'account_type' => 'business',
                        'provider_user_id' => null,
                        'display_name' => $instagram['username'] ?? $pageAccount->display_name,
                        'username' => $instagram['username'] ?? null,
                        'access_token' => $page['access_token'],
                        'refresh_token' => null,
                        'scopes' => ['instagram_basic', 'instagram_content_publish'],
                        'access_token_expires_at' => null,
                        'status' => 'connected',
                        'metadata' => ['source' => 'meta_oauth', 'facebook_page_id' => $page['id']],
                    ],
                );
            }
        }

        return redirect()->route('social-accounts.index')->with('status', 'Your Meta Pages and linked Instagram accounts were connected.');
    }

    public function redirectTikTok(Request $request): RedirectResponse
    {
        $clientKey = config('services.tiktok.client_key');

        abort_unless(is_string($clientKey) && $clientKey !== '', 503, 'Configure TIKTOK_CLIENT_KEY before connecting TikTok.');

        $state = Str::random(48);
        $request->session()->put('oauth.tiktok.state', $state);

        return redirect()->away('https://www.tiktok.com/v2/auth/authorize/?'.http_build_query([
            'client_key' => $clientKey,
            'response_type' => 'code',
            'scope' => 'user.info.basic,video.publish,video.upload',
            'redirect_uri' => route('social-accounts.tiktok.callback'),
            'state' => $state,
        ]));
    }

    public function callbackTikTok(Request $request): RedirectResponse
    {
        $this->validateState($request, 'tiktok');
        $request->session()->forget('oauth.tiktok.state');

        if ($request->filled('error')) {
            return redirect()->route('social-accounts.index')
                ->withErrors(['account' => 'TikTok authorization was cancelled or denied.']);
        }

        $validated = $request->validate(['code' => ['required', 'string', 'max:4096']]);
        $clientKey = config('services.tiktok.client_key');
        $clientSecret = config('services.tiktok.client_secret');

        abort_unless(
            is_string($clientKey) && $clientKey !== '' && is_string($clientSecret) && $clientSecret !== '',
            503,
        );

        $redirectUri = route('social-accounts.tiktok.callback');
        $tokenResponse = Http::asForm()->acceptJson()->timeout(30)
            ->post(rtrim(config('services.tiktok.base_url'), '/').'/v2/oauth/token/', [
                'client_key' => $clientKey,
                'client_secret' => $clientSecret,
                'code' => $validated['code'],
                'grant_type' => 'authorization_code',
                'redirect_uri' => $redirectUri,
            ]);

        if (! $tokenResponse->successful() || ! is_string($accessToken = $tokenResponse->json('access_token'))) {
            throw new RuntimeException('TikTok could not exchange the authorization code for an access token.');
        }

        $openId = $tokenResponse->json('open_id');

        if (! is_string($openId)) {
            throw new RuntimeException('TikTok did not return an account identifier.');
        }

        $profileResponse = Http::withToken($accessToken)->acceptJson()->timeout(30)
            ->get(rtrim(config('services.tiktok.base_url'), '/').'/v2/user/info/', [
                'fields' => 'open_id,union_id,avatar_url,display_name',
            ]);
        $profile = $profileResponse->json('data.user');

        if (! $profileResponse->successful() || ! is_array($profile)) {
            throw new RuntimeException('TikTok could not retrieve the authorized user profile.');
        }

        SocialAccount::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'platform' => 'tiktok',
                'platform_account_id' => $openId,
            ],
            [
                'account_type' => 'creator',
                'provider_user_id' => $openId,
                'display_name' => $profile['display_name'] ?? 'TikTok account',
                'username' => null,
                'access_token' => $accessToken,
                'refresh_token' => $tokenResponse->json('refresh_token'),
                'scopes' => explode(',', (string) $tokenResponse->json('scope', '')),
                'access_token_expires_at' => now()->addSeconds((int) $tokenResponse->json('expires_in', 0)),
                'refresh_token_expires_at' => now()->addSeconds((int) $tokenResponse->json('refresh_expires_in', 0)),
                'status' => 'connected',
                'metadata' => [
                    'union_id' => $profile['union_id'] ?? null,
                    'avatar_url' => $profile['avatar_url'] ?? null,
                ],
            ],
        );

        return redirect()->route('social-accounts.index')->with('status', 'The TikTok account was connected.');
    }

    public function redirectYouTube(Request $request): RedirectResponse
    {
        $clientId = config('services.youtube.client_id');

        abort_unless(is_string($clientId) && $clientId !== '', 503, 'Configure GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET before connecting YouTube.');

        $state = Str::random(48);
        $request->session()->put('oauth.youtube.state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => route('social-accounts.youtube.callback'),
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/youtube.upload https://www.googleapis.com/auth/youtube.readonly https://www.googleapis.com/auth/userinfo.profile',
            'access_type' => 'offline',
            'include_granted_scopes' => 'true',
            'prompt' => 'consent',
            'state' => $state,
        ]));
    }

    public function callbackYouTube(Request $request): RedirectResponse
    {
        $this->validateState($request, 'youtube');
        $request->session()->forget('oauth.youtube.state');

        if ($request->filled('error')) {
            return $this->authorizationDenied('youtube');
        }

        $validated = $request->validate(['code' => ['required', 'string', 'max:4096']]);
        $clientId = config('services.youtube.client_id');
        $clientSecret = config('services.youtube.client_secret');

        abort_unless(is_string($clientId) && $clientId !== '' && is_string($clientSecret) && $clientSecret !== '', 503);

        $tokenResponse = Http::asForm()->acceptJson()->timeout(30)
            ->post('https://oauth2.googleapis.com/token', [
                'code' => $validated['code'],
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => route('social-accounts.youtube.callback'),
                'grant_type' => 'authorization_code',
            ]);

        if (! $tokenResponse->successful() || ! is_string($accessToken = $tokenResponse->json('access_token'))) {
            throw new RuntimeException('Google could not exchange the YouTube authorization code. Check the authorized redirect URL and OAuth client.');
        }

        $channelsResponse = Http::withToken($accessToken)->acceptJson()->timeout(30)
            ->get('https://www.googleapis.com/youtube/v3/channels', [
                'part' => 'id,snippet',
                'mine' => 'true',
                'maxResults' => 50,
            ]);

        if (! $channelsResponse->successful() || ! is_array($channels = $channelsResponse->json('items'))) {
            throw new RuntimeException('YouTube could not find a channel for this Google account. Enable YouTube Data API v3 and select an account with a channel.');
        }

        if ($channels === []) {
            return redirect()->route('social-accounts.index')
                ->withErrors(['account' => 'This Google account has no YouTube channel to connect.']);
        }

        $expiresAt = now()->addSeconds(max(0, (int) $tokenResponse->json('expires_in', 0)));

        foreach ($channels as $channel) {
            $channelId = $channel['id'] ?? null;

            if (! is_string($channelId)) {
                continue;
            }

            SocialAccount::query()->updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'platform' => 'youtube',
                    'platform_account_id' => $channelId,
                ],
                [
                    'account_type' => 'channel',
                    'provider_user_id' => null,
                    'display_name' => $channel['snippet']['title'] ?? 'YouTube channel',
                    'username' => $channel['snippet']['customUrl'] ?? null,
                    'access_token' => $accessToken,
                    'refresh_token' => $tokenResponse->json('refresh_token'),
                    'scopes' => explode(' ', (string) $tokenResponse->json('scope', '')),
                    'access_token_expires_at' => $expiresAt,
                    'refresh_token_expires_at' => null,
                    'status' => 'connected',
                    'metadata' => [
                        'thumbnail_url' => $channel['snippet']['thumbnails']['default']['url'] ?? null,
                    ],
                ],
            );
        }

        return redirect()->route('social-accounts.index')->with('status', 'Your YouTube channel was connected.');
    }

    public function redirectTwitter(Request $request): RedirectResponse
    {
        $clientId = config('services.twitter.client_id');

        abort_unless(is_string($clientId) && $clientId !== '', 503, 'Configure TWITTER_CLIENT_ID before connecting X/Twitter.');

        $state = Str::random(48);
        $verifier = Str::random(64);
        $request->session()->put('oauth.twitter.state', $state);
        $request->session()->put('oauth.twitter.verifier', $verifier);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        return redirect()->away('https://twitter.com/i/oauth2/authorize?'.http_build_query([
            'response_type' => 'code',
            'client_id' => $clientId,
            'redirect_uri' => route('social-accounts.twitter.callback'),
            'scope' => 'users.read tweet.read tweet.write offline.access',
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ]));
    }

    public function callbackTwitter(Request $request): RedirectResponse
    {
        $this->validateState($request, 'twitter');
        $request->session()->forget('oauth.twitter.state');

        if ($request->filled('error')) {
            $request->session()->forget('oauth.twitter.verifier');

            return $this->authorizationDenied('X/Twitter');
        }

        $validated = $request->validate(['code' => ['required', 'string', 'max:4096']]);
        $verifier = $request->session()->pull('oauth.twitter.verifier');
        $clientId = config('services.twitter.client_id');
        $clientSecret = config('services.twitter.client_secret');

        abort_unless(is_string($clientId) && $clientId !== '' && is_string($verifier), 419, 'The X/Twitter authorization session expired. Try connecting again.');

        $tokenRequest = Http::asForm()->acceptJson()->timeout(30);

        if (is_string($clientSecret) && $clientSecret !== '') {
            $tokenRequest->withBasicAuth($clientId, $clientSecret);
        }

        $tokenResponse = $tokenRequest->post('https://api.twitter.com/2/oauth2/token', [
            'code' => $validated['code'],
            'grant_type' => 'authorization_code',
            'client_id' => $clientId,
            'redirect_uri' => route('social-accounts.twitter.callback'),
            'code_verifier' => $verifier,
        ]);

        if (! $tokenResponse->successful() || ! is_string($accessToken = $tokenResponse->json('access_token'))) {
            throw new RuntimeException('X/Twitter could not exchange the authorization code. Check the callback URL and OAuth 2.0 app settings.');
        }

        $profileResponse = Http::withToken($accessToken)->acceptJson()->timeout(30)
            ->get('https://api.twitter.com/2/users/me', ['user.fields' => 'id,name,username,profile_image_url']);
        $profile = $profileResponse->json('data');

        if (! $profileResponse->successful() || ! is_array($profile) || ! is_string($profile['id'] ?? null)) {
            throw new RuntimeException('X/Twitter could not retrieve the authorized profile.');
        }

        SocialAccount::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'platform' => 'twitter',
                'platform_account_id' => $profile['id'],
            ],
            [
                'account_type' => 'profile',
                'provider_user_id' => $profile['id'],
                'display_name' => $profile['name'] ?? $profile['username'] ?? 'X/Twitter account',
                'username' => $profile['username'] ?? null,
                'access_token' => $accessToken,
                'refresh_token' => $tokenResponse->json('refresh_token'),
                'scopes' => explode(' ', (string) $tokenResponse->json('scope', '')),
                'access_token_expires_at' => now()->addSeconds(max(0, (int) $tokenResponse->json('expires_in', 0))),
                'refresh_token_expires_at' => null,
                'status' => 'connected',
                'metadata' => ['profile_image_url' => $profile['profile_image_url'] ?? null],
            ],
        );

        return redirect()->route('social-accounts.index')->with('status', 'Your X/Twitter account was connected.');
    }

    public function redirectPinterest(Request $request): RedirectResponse
    {
        $appId = config('services.pinterest.app_id');

        abort_unless(is_string($appId) && $appId !== '', 503, 'Configure PINTEREST_APP_ID and PINTEREST_APP_SECRET before connecting Pinterest.');

        $state = Str::random(48);
        $request->session()->put('oauth.pinterest.state', $state);

        return redirect()->away('https://www.pinterest.com/oauth/?'.http_build_query([
            'client_id' => $appId,
            'redirect_uri' => route('social-accounts.pinterest.callback'),
            'response_type' => 'code',
            'scope' => 'user_accounts:read,boards:read,pins:read,pins:write',
            'state' => $state,
        ]));
    }

    public function callbackPinterest(Request $request): RedirectResponse
    {
        $this->validateState($request, 'pinterest');
        $request->session()->forget('oauth.pinterest.state');

        if ($request->filled('error')) {
            return $this->authorizationDenied('Pinterest');
        }

        $validated = $request->validate(['code' => ['required', 'string', 'max:4096']]);
        $appId = config('services.pinterest.app_id');
        $appSecret = config('services.pinterest.app_secret');

        abort_unless(is_string($appId) && $appId !== '' && is_string($appSecret) && $appSecret !== '', 503);

        $baseUrl = 'https://api.pinterest.com/v5';
        $tokenResponse = Http::asForm()->withBasicAuth($appId, $appSecret)->acceptJson()->timeout(30)
            ->post($baseUrl.'/oauth/token', [
                'grant_type' => 'authorization_code',
                'code' => $validated['code'],
                'redirect_uri' => route('social-accounts.pinterest.callback'),
            ]);

        if (! $tokenResponse->successful() || ! is_string($accessToken = $tokenResponse->json('access_token'))) {
            throw new RuntimeException('Pinterest could not exchange the authorization code. Check the app callback URL and permissions.');
        }

        $profileResponse = Http::withToken($accessToken)->acceptJson()->timeout(30)->get($baseUrl.'/user_account');
        $profile = $profileResponse->json();

        if (! $profileResponse->successful() || ! is_array($profile) || ! is_string($profile['username'] ?? null)) {
            throw new RuntimeException('Pinterest could not retrieve the authorized account.');
        }

        $boardsResponse = Http::withToken($accessToken)->acceptJson()->timeout(30)
            ->get($baseUrl.'/boards', ['page_size' => 100]);

        if (! $boardsResponse->successful() || ! is_array($boardsResponse->json('items'))) {
            throw new RuntimeException('Pinterest could not retrieve the boards for this account.');
        }

        $accountId = (string) ($profile['id'] ?? $profile['username']);
        $boards = collect($boardsResponse->json('items'))
            ->filter(fn (array $board): bool => is_string($board['id'] ?? null))
            ->map(fn (array $board): array => [
                'id' => $board['id'],
                'name' => $board['name'] ?? 'Pinterest board',
            ])
            ->values()
            ->all();

        SocialAccount::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'platform' => 'pinterest',
                'platform_account_id' => $accountId,
            ],
            [
                'account_type' => 'profile',
                'provider_user_id' => $accountId,
                'display_name' => $profile['business_name'] ?? $profile['username'],
                'username' => $profile['username'],
                'access_token' => $accessToken,
                'refresh_token' => $tokenResponse->json('refresh_token'),
                'scopes' => explode(',', (string) $tokenResponse->json('scope', '')),
                'access_token_expires_at' => now()->addSeconds(max(0, (int) $tokenResponse->json('expires_in', 0))),
                'refresh_token_expires_at' => null,
                'status' => 'connected',
                'metadata' => ['boards' => $boards],
            ],
        );

        return redirect()->route('social-accounts.index')->with('status', 'Your Pinterest account was connected.');
    }

    private function authorizationDenied(string $provider): RedirectResponse
    {
        return redirect()->route('social-accounts.index')
            ->withErrors(['account' => "{$provider} authorization was cancelled or denied."]);
    }

    private function validateState(Request $request, string $provider): void
    {
        $expected = $request->session()->pull("oauth.{$provider}.state");
        $received = $request->query('state');

        abort_unless(
            is_string($expected) && is_string($received) && hash_equals($expected, $received),
            419,
            'The social account authorization state is invalid or expired.',
        );
    }
}
