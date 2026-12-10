<?php
namespace Tests\Feature;
use App\Models\Report;
use Tests\TestCase;

class AdminTest extends TestCase
{
    public function test_guests_and_normal_users_cannot_open_the_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs($this->makeUser())->get('/admin')->assertForbidden();
        $this->actingAs($this->makeUser())->get('/admin/listings')->assertForbidden();
        $this->actingAs($this->makeUser())->get('/admin/users')->assertForbidden();
        $this->actingAs($this->makeUser())->get('/admin/reports')->assertForbidden();
    }

    public function test_admin_pages_load(): void
    {
        $admin = $this->makeAdmin();
        foreach (['/admin', '/admin/listings', '/admin/users', '/admin/reports'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_approves_a_pending_listing_and_it_becomes_public(): void
    {
        $listing = $this->makeListing($this->makeUser(), ['status' => 'pending']);
        $this->get(route('bikes.show', $listing))->assertNotFound();

        $this->actingAs($this->makeAdmin())->patch(route('admin.listings.approve', $listing))->assertSessionHas('ok');
        $this->assertSame('active', $listing->fresh()->status);
        $this->get(route('bikes.show', $listing))->assertOk();
    }

    public function test_admin_rejects_and_deletes_listings(): void
    {
        $admin = $this->makeAdmin();
        $listing = $this->makeListing($this->makeUser());
        $this->actingAs($admin)->patch(route('admin.listings.reject', $listing));
        $this->assertSame('rejected', $listing->fresh()->status);
        $this->actingAs($admin)->delete(route('admin.listings.destroy', $listing));
        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
    }

    public function test_normal_user_cannot_approve_listings(): void
    {
        $listing = $this->makeListing($this->makeUser(), ['status' => 'pending']);
        $this->actingAs($this->makeUser())->patch(route('admin.listings.approve', $listing))->assertForbidden();
        $this->assertSame('pending', $listing->fresh()->status);
    }

    public function test_admin_can_suspend_and_reactivate_a_user(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makeUser();
        $this->actingAs($admin)->patch(route('admin.users.toggle', $user));
        $this->assertSame('suspended', $user->fresh()->status);
        $this->actingAs($admin)->patch(route('admin.users.toggle', $user));
        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_admin_cannot_suspend_themselves(): void
    {
        $admin = $this->makeAdmin();
        $this->actingAs($admin)->patch(route('admin.users.toggle', $admin))->assertSessionHas('err');
        $this->assertSame('active', $admin->fresh()->status);
    }

    public function test_resolving_a_report_takes_the_listing_down(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $r1 = Report::create(['reporter_id' => $this->makeUser()->id, 'listing_id' => $listing->id, 'reason' => 'Looks like a scam listing', 'status' => 'open']);
        $r2 = Report::create(['reporter_id' => $this->makeUser()->id, 'listing_id' => $listing->id, 'reason' => 'Fake photos used here', 'status' => 'open']);

        $this->actingAs($this->makeAdmin())->patch(route('admin.reports.resolve', $r1))->assertSessionHas('ok');
        $this->assertSame('rejected', $listing->fresh()->status);
        $this->assertSame('resolved', $r1->fresh()->status);
        $this->assertSame('resolved', $r2->fresh()->status);
    }

    public function test_dismissing_a_report_keeps_the_listing(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $report = Report::create(['reporter_id' => $this->makeUser()->id, 'listing_id' => $listing->id, 'reason' => 'Not sure about this one', 'status' => 'open']);
        $this->actingAs($this->makeAdmin())->patch(route('admin.reports.dismiss', $report));
        $this->assertSame('dismissed', $report->fresh()->status);
        $this->assertSame('active', $listing->fresh()->status);
    }
}
