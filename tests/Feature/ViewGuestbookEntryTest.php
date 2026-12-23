<?php

namespace Tests\Feature;

use App\Filament\Resources\GuestbookEntries\GuestbookEntryResource;
use App\Filament\Resources\GuestbookEntries\Pages\ViewGuestbookEntry;
use App\Models\GuestbookEntry;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ViewGuestbookEntryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_webmaster_can_read_the_full_message_and_approve_it(): void
    {
        $this->signInAsWebmaster();
        $message = str_repeat('Read this message before approving. ', 10);
        $entry = GuestbookEntry::factory()->create(['message' => $message]);

        Livewire::test(ViewGuestbookEntry::class, ['record' => $entry->getKey()])
            ->assertOk()
            ->assertSchemaStateSet(['message' => $message])
            ->assertActionVisible('approve')
            ->callAction('approve');

        $this->assertTrue($entry->refresh()->is_approved);
    }

    public function test_webmaster_can_unpublish_an_approved_entry(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->approved()->create();

        Livewire::test(ViewGuestbookEntry::class, ['record' => $entry->getKey()])
            ->assertActionVisible('unpublish')
            ->callAction('unpublish');

        $this->assertFalse($entry->refresh()->is_approved);
    }

    public function test_webmaster_can_reject_and_delete_a_pending_entry(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->create();

        Livewire::test(ViewGuestbookEntry::class, ['record' => $entry->getKey()])
            ->assertActionVisible('delete')
            ->callAction('delete')
            ->assertRedirect(GuestbookEntryResource::getUrl('index'));

        $this->assertModelMissing($entry);
    }

    public function test_private_entry_has_no_publication_actions(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->privateMessage()->create();

        Livewire::test(ViewGuestbookEntry::class, ['record' => $entry->getKey()])
            ->assertOk()
            ->assertActionHidden('approve')
            ->assertActionHidden('unpublish')
            ->assertActionVisible('delete');
    }

    public function test_non_webmaster_cannot_open_a_private_entry(): void
    {
        config(['admin.email' => 'webmaster@example.com']);
        $this->actingAs(User::factory()->create(['email' => 'visitor@example.com']));
        $entry = GuestbookEntry::factory()->privateMessage()->create();

        $response = $this->get(GuestbookEntryResource::getUrl('view', ['record' => $entry], panel: 'admin'));

        $response->assertForbidden();
    }

    private function signInAsWebmaster(): void
    {
        config(['admin.email' => 'webmaster@example.com']);
        $this->actingAs(User::factory()->create(['email' => 'webmaster@example.com']));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }
}
