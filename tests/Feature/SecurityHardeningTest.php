<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_http_requests_are_redirected_to_https_when_forced(): void
    {
        config(['app.force_https' => true]);

        $response = $this->get('/events')->assertStatus(301);

        $this->assertStringStartsWith('https://', (string) $response->headers->get('Location'));
        $this->assertStringEndsWith('/events', (string) $response->headers->get('Location'));
    }

    public function test_forwarded_https_is_trusted_only_from_configured_proxy(): void
    {
        config(['trustedproxy.proxies' => '127.0.0.1']);

        $ticket = Attendee::factory()->create()->ticket;

        $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'event.test',
            'HTTP_X_FORWARDED_HOST' => 'event.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/')->assertOk();

        $this->assertTrue(request()->isSecure());
        $this->assertSame('event.test', request()->getHost());
        $this->assertStringStartsWith(
            "https://event.test/tickets/{$ticket->token}",
            $ticket->publicUrl(),
        );
    }

    public function test_forwarded_https_is_ignored_from_an_untrusted_proxy(): void
    {
        config(['trustedproxy.proxies' => '10.0.0.1']);

        $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'event.test',
            'HTTP_X_FORWARDED_HOST' => 'event.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/')->assertOk();

        $this->assertFalse(request()->isSecure());
    }

    public function test_session_cookie_can_be_marked_secure(): void
    {
        config(['session.secure' => true]);
        $user = User::factory()->petugas()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $cookie = $response->getCookie((string) config('session.cookie'));

        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isSecure());
    }

    public function test_public_ticket_and_qr_responses_are_not_cacheable(): void
    {
        $ticket = Attendee::factory()->create()->ticket;

        $this->get("/tickets/{$ticket->token}")
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, no-store, private')
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get("/tickets/{$ticket->token}/qr")
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, no-store, private')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
