<?php

namespace Tests\Feature;

use App\Filament\Resources\GuestbookEntries\GuestbookEntryResource;
use App\Filament\Resources\GuestbookEntries\Pages\ListGuestbookEntries;
use App\Models\GuestbookEntry;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ViewGuestbookEntryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_webmaster_can_read_the_full_message_in_the_modal(): void
    {
        $this->signInAsWebmaster();
        $message = str_repeat('Read this message before approving. ', 10).'End of message.';
        $entry = GuestbookEntry::factory()->create(['message' => $message]);

        Livewire::test(ListGuestbookEntries::class)
            ->assertOk()
            ->mountAction(TestAction::make('view')->table($entry))
            ->assertMountedActionModalSee($message);
    }

    public function test_webmaster_can_approve_an_entry_from_the_modal(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->create();

        Livewire::test(ListGuestbookEntries::class)
            ->callAction([
                TestAction::make('view')->table($entry),
                TestAction::make('approve'),
            ]);

        $this->assertTrue($entry->refresh()->is_approved);
    }

    public function test_webmaster_can_unpublish_an_approved_entry_from_the_modal(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->approved()->create();

        Livewire::test(ListGuestbookEntries::class)
            ->callAction([
                TestAction::make('view')->table($entry),
                TestAction::make('unpublish'),
            ]);

        $this->assertFalse($entry->refresh()->is_approved);
    }

    public function test_webmaster_can_reject_and_delete_a_pending_entry_from_the_modal(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->create();

        Livewire::test(ListGuestbookEntries::class)
            ->callAction([
                TestAction::make('view')->table($entry),
                TestAction::make('delete'),
            ]);

        $this->assertModelMissing($entry);
    }

    public function test_private_entry_has_no_publication_actions_in_modal(): void
    {
        $this->signInAsWebmaster();
        $entry = GuestbookEntry::factory()->privateMessage()->create();

        Livewire::test(ListGuestbookEntries::class)
            ->assertActionHidden([TestAction::make('view')->table($entry), TestAction::make('approve')])
            ->assertActionHidden([TestAction::make('view')->table($entry), TestAction::make('unpublish')])
            ->assertActionVisible([TestAction::make('view')->table($entry), TestAction::make('delete')]);
    }

    public function test_non_webmaster_cannot_open_the_guestbook_admin_list(): void
    {
        config(['admin.email' => 'webmaster@example.com']);
        $this->actingAs(User::factory()->create(['email' => 'visitor@example.com']));

        $response = $this->get(GuestbookEntryResource::getUrl('index', panel: 'admin'));

        $response->assertForbidden();
    }

    private function signInAsWebmaster(): void
    {
        config(['admin.email' => 'webmaster@example.com']);
        $this->actingAs(User::factory()->create(['email' => 'webmaster@example.com']));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }
}
