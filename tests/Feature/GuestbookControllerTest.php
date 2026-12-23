<?php

namespace Tests\Feature;

use App\Models\GuestbookEntry;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class GuestbookControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_submission_is_pending_even_if_approval_is_supplied(): void
    {
        $response = $this->post(route('guestbook.store'), [
            'name' => 'Metalhead',
            'message' => 'Check out this demo.',
            'website' => 'https://example.com',
            'is_approved' => true,
        ]);

        $response->assertRedirect(route('guestbook.index'));
        $response->assertSessionHas('guestbook_status', 'pending');
        $this->assertDatabaseHas('guestbook_entries', [
            'name' => 'Metalhead',
            'message' => 'Check out this demo.',
            'website' => 'https://example.com',
            'is_approved' => false,
            'is_private' => false,
        ]);
    }

    public function test_private_submission_is_saved_and_redirects_to_english_guestbook(): void
    {
        $response = $this->post(route('en.guestbook.store'), [
            'name' => 'Visitor',
            'message' => 'For the webmaster only.',
            'is_private' => '1',
        ]);

        $response->assertRedirect(route('en.guestbook.index'));
        $response->assertSessionHas('guestbook_status', 'private');
        $this->assertDatabaseHas('guestbook_entries', [
            'name' => 'Visitor',
            'message' => 'For the webmaster only.',
            'is_approved' => false,
            'is_private' => true,
        ]);
    }

    #[TestWith(['guestbook.index'])]
    #[TestWith(['en.guestbook.index'])]
    public function test_only_approved_public_entries_are_visible(string $routeName): void
    {
        GuestbookEntry::factory()->approved()->create(['message' => 'Public signature']);
        GuestbookEntry::factory()->create(['message' => 'Pending signature']);
        GuestbookEntry::factory()->privateMessage()->create(['message' => 'Private signature']);
        GuestbookEntry::factory()->privateMessage()->approved()->create(['message' => 'Accidentally approved private signature']);

        $response = $this->get(route($routeName));

        $response->assertOk()
            ->assertSee('Public signature')
            ->assertDontSee('Pending signature')
            ->assertDontSee('Private signature')
            ->assertDontSee('Accidentally approved private signature');
    }

    #[TestWith(['guestbook.index', 1, 'Recent signature', 'Oldest signature'])]
    #[TestWith(['guestbook.index', 2, 'Oldest signature', 'Recent signature'])]
    #[TestWith(['en.guestbook.index', 1, 'Recent signature', 'Oldest signature'])]
    #[TestWith(['en.guestbook.index', 2, 'Oldest signature', 'Recent signature'])]
    public function test_public_entries_are_paginated_twenty_at_a_time(string $routeName, int $page, string $visible, string $hidden): void
    {
        GuestbookEntry::factory()->approved()->create(['message' => 'Oldest signature']);
        GuestbookEntry::factory()->approved()->count(20)->create(['message' => 'Recent signature']);

        $response = $this->get(route($routeName, ['page' => $page]));

        $response->assertOk()
            ->assertSee($visible)
            ->assertDontSee($hidden);
    }

    public function test_approved_content_is_escaped_and_http_links_are_clickable(): void
    {
        GuestbookEntry::factory()->approved()->create([
            'name' => '<script>alert(1)</script>',
            'message' => '<img src=x onerror=alert(1)> https://example.com/demo javascript:alert(1)',
            'website' => 'https://example.org',
        ]);

        $response = $this->get(route('guestbook.index'));

        $response->assertOk()
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('<img src=x onerror=alert(1)>')
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('href="https://example.com/demo"', false)
            ->assertSee('href="https://example.org"', false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_untrusted_website_from_database_remains_plain_text(): void
    {
        GuestbookEntry::factory()->approved()->create(['website' => 'javascript:alert(1)']);

        $response = $this->get(route('guestbook.index'));

        $response->assertOk()
            ->assertSee('javascript:alert(1)')
            ->assertDontSee('href="javascript:', false);
    }

    public function test_empty_submission_requires_a_name_and_message(): void
    {
        $response = $this->from(route('guestbook.index'))->post(route('guestbook.store'), []);

        $response->assertRedirect(route('guestbook.index'))
            ->assertSessionHasErrors([
                'name' => 'Escribe tu nombre o alias.',
                'message' => 'Escribe un mensaje.',
            ]);
        $this->assertDatabaseCount('guestbook_entries', 0);
    }

    #[TestWith(['website', 'javascript:alert(1)'])]
    #[TestWith(['website', 'data:text/html,test'])]
    #[TestWith(['is_private', 'invalid'])]
    #[TestWith(['company', 'spam'])]
    #[TestWith(['name', ['invalid']])]
    #[TestWith(['message', ['invalid']])]
    public function test_invalid_submission_is_rejected(string $field, mixed $value): void
    {
        $payload = [
            'name' => 'Visitor',
            'message' => 'Hello!',
            $field => $value,
        ];

        $response = $this->from(route('guestbook.index'))->post(route('guestbook.store'), $payload);

        $response->assertRedirect(route('guestbook.index'))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('guestbook_entries', 0);
    }

    public function test_submission_length_limits_are_enforced(): void
    {
        $response = $this->from(route('guestbook.index'))->post(route('guestbook.store'), [
            'name' => str_repeat('n', 51),
            'message' => str_repeat('m', 1001),
            'website' => 'https://example.com/'.str_repeat('x', 256),
        ]);

        $response->assertRedirect(route('guestbook.index'))->assertSessionHasErrors(['name', 'message', 'website']);
        $this->assertDatabaseCount('guestbook_entries', 0);
    }

    #[TestWith(['guestbook.store', 'en.guestbook.store'])]
    #[TestWith(['en.guestbook.store', 'guestbook.store'])]
    public function test_submission_limit_is_shared_between_languages(string $firstRoute, string $secondRoute): void
    {
        $payload = ['name' => 'Visitor', 'message' => 'Hello!'];

        $this->post(route($firstRoute), $payload)->assertRedirect();

        $response = $this->post(route($secondRoute), $payload);

        $response->assertTooManyRequests();
        $this->assertDatabaseCount('guestbook_entries', 1);
    }

    public function test_another_submission_is_allowed_after_one_minute(): void
    {
        $payload = ['name' => 'Visitor', 'message' => 'Hello!'];

        $this->post(route('guestbook.store'), $payload)->assertRedirect();
        $this->travel(61)->seconds();

        $response = $this->post(route('guestbook.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseCount('guestbook_entries', 2);
    }

    public function test_submission_limit_is_independent_for_each_ip_address(): void
    {
        $payload = ['name' => 'Visitor', 'message' => 'Hello!'];

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
            ->post(route('guestbook.store'), $payload)
            ->assertRedirect();

        $response = $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.2'])
            ->post(route('guestbook.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseCount('guestbook_entries', 2);
    }
}
