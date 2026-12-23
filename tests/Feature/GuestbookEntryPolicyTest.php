<?php

namespace Tests\Feature;

use App\Models\GuestbookEntry;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class GuestbookEntryPolicyTest extends TestCase
{
    public function test_only_webmaster_can_review_and_moderate_entries(): void
    {
        config(['admin.email' => 'webmaster@example.com']);
        $webmaster = User::factory()->make(['email' => 'webmaster@example.com']);
        $visitor = User::factory()->make(['email' => 'visitor@example.com']);
        $entry = GuestbookEntry::factory()->make();
        $privateEntry = GuestbookEntry::factory()->privateMessage()->make();

        $this->assertTrue(Gate::forUser($webmaster)->allows('viewAny', GuestbookEntry::class));
        $this->assertTrue(Gate::forUser($webmaster)->allows('view', $privateEntry));
        $this->assertTrue(Gate::forUser($webmaster)->allows('update', $entry));
        $this->assertTrue(Gate::forUser($webmaster)->allows('delete', $privateEntry));
        $this->assertFalse(Gate::forUser($webmaster)->allows('update', $privateEntry));
        $this->assertFalse(Gate::forUser($visitor)->allows('viewAny', GuestbookEntry::class));
        $this->assertFalse(Gate::forUser($visitor)->allows('view', $privateEntry));
        $this->assertFalse(Gate::forUser($visitor)->allows('update', $entry));
        $this->assertFalse(Gate::forUser($visitor)->allows('delete', $entry));
    }
}
