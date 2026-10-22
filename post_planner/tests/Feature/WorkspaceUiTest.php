<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WorkspaceUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_see_the_refreshed_sign_in_screen(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to your workspace')
            ->assertSee('Welcome back');
    }

    public function test_authenticated_user_can_view_the_workspace_pages(): void
    {
        $user = User::factory()->create(['name' => 'Taylor Morgan']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Good to see you, Taylor')
            ->assertSee('Connected channels')
            ->assertSee('Recent posts');

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Content planner')
            ->assertSee('Create a new post')
            ->assertSee('Upload media');

        $this->get(route('social-accounts.index'))
            ->assertOk()
            ->assertSee('Facebook &amp; Instagram')
            ->assertSee('YouTube')
            ->assertSee('Twitter / X')
            ->assertSee('Pinterest')
            ->assertSee('Setup needed')
            ->assertSee('/social-accounts/youtube/callback');
    }

    public function test_youtube_oauth_connects_and_encrypts_the_channel_token(): void
    {
        config([
            'services.youtube.client_id' => 'test-google-client',
            'services.youtube.client_secret' => 'test-google-secret',
        ]);
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'youtube-secret-token',
                'refresh_token' => 'youtube-refresh-token',
                'expires_in' => 3600,
                'scope' => 'https://www.googleapis.com/auth/youtube.upload',
            ]),
            'https://www.googleapis.com/youtube/v3/channels*' => Http::response([
                'items' => [[
                    'id' => 'UCchannel123',
                    'snippet' => ['title' => 'My Channel', 'customUrl' => '@mychannel'],
                ]],
            ]),
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);
        $redirect = $this->get(route('social-accounts.youtube.redirect'))->assertRedirect();
        parse_str((string) parse_url($redirect->headers->get('Location'), PHP_URL_QUERY), $authorization);

        $this->get(route('social-accounts.youtube.callback', [
            'state' => $authorization['state'],
            'code' => 'test-authorization-code',
        ]))->assertRedirect(route('social-accounts.index'));

        $storedToken = DB::table('social_accounts')->where('platform_account_id', 'UCchannel123')->value('access_token');

        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $user->id,
            'platform' => 'youtube',
            'platform_account_id' => 'UCchannel123',
            'display_name' => 'My Channel',
            'status' => 'connected',
        ]);
        $this->assertNotSame('youtube-secret-token', $storedToken);
        $this->assertSame('youtube-secret-token', $user->socialAccounts()->first()->access_token);
    }

    public function test_oauth_callback_rejects_a_mismatched_state(): void
    {
        config([
            'services.youtube.client_id' => 'test-google-client',
            'services.youtube.client_secret' => 'test-google-secret',
        ]);
        Http::preventStrayRequests();

        $this->actingAs(User::factory()->create())
            ->withSession(['oauth.youtube.state' => 'correct-state'])
            ->get(route('social-accounts.youtube.callback', [
                'state' => 'wrong-state',
                'code' => 'test-authorization-code',
            ]))
            ->assertStatus(419);

        $this->assertDatabaseCount('social_accounts', 0);
    }
}
