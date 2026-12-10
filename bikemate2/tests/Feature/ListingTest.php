<?php
namespace Tests\Feature;
use App\Models\{Bike, BikeImage, Listing};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingTest extends TestCase
{
    private function payload(array $o = []): array
    {
        return $o + ['type' => 'sale', 'brand' => 'Honda', 'model' => 'CB Hornet', 'year' => 2020, 'mileage' => 12000, 'engine_cc' => 160,
            'condition' => 'good', 'location' => 'Dhaka', 'price' => 250000, 'description' => 'Clean bike'];
    }

    public function test_guest_is_sent_to_login_for_sell_page(): void
    {
        $this->get('/sell')->assertRedirect(route('login'));
    }

    public function test_user_publishes_listing_with_photos_and_it_waits_for_approval(): void
    {
        Storage::fake('public');
        $user = $this->makeUser();
        $this->actingAs($user)->post('/sell', $this->payload(['images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')]]))
            ->assertRedirect(route('dashboard'));

        $listing = Listing::firstOrFail();
        $this->assertSame('pending', $listing->status);
        $this->assertSame($user->id, $listing->bike->owner_id);
        $this->assertSame(2, BikeImage::count());
        Storage::disk('public')->assertExists(BikeImage::first()->image_path);
    }

    public function test_renting_out_a_bike_makes_the_user_a_provider(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user)->post('/sell', $this->payload(['type' => 'rent', 'price' => 1200]))->assertSessionHasNoErrors();
        $this->assertSame('provider', $user->fresh()->role);
    }

    public function test_validation_rules_are_enforced(): void
    {
        $this->actingAs($this->makeUser())
            ->post('/sell', $this->payload(['year' => 1900, 'price' => 0, 'brand' => '']))
            ->assertSessionHasErrors(['year', 'price', 'brand']);
        $this->assertSame(0, Listing::count());
    }

    public function test_more_than_five_photos_are_rejected(): void
    {
        Storage::fake('public');
        $images = array_map(fn ($i) => UploadedFile::fake()->image("p$i.jpg"), range(1, 6));
        $this->actingAs($this->makeUser())->post('/sell', $this->payload(['images' => $images]))->assertSessionHasErrors('images');
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs($this->makeUser())
            ->post('/sell', $this->payload(['images' => [UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf')]]))
            ->assertSessionHasErrors('images.0');
    }

    public function test_only_the_owner_can_edit_or_delete(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $listing = $this->makeListing($owner, ['type' => 'sale']);

        $this->actingAs($other)->get(route('listings.edit', $listing))->assertForbidden();
        $this->actingAs($other)->put(route('listings.update', $listing), $this->payload())->assertForbidden();
        $this->actingAs($other)->delete(route('listings.destroy', $listing))->assertForbidden();
        $this->assertSame(1, Listing::count());
    }

    public function test_owner_can_update_a_listing(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner, ['type' => 'sale']);
        $this->actingAs($owner)->put(route('listings.update', $listing), $this->payload(['price' => 199000, 'model' => 'Updated']))
            ->assertRedirect(route('dashboard'));
        $this->assertEquals(199000, $listing->fresh()->price);
        $this->assertSame('Updated', $listing->bike->fresh()->model);
    }

    public function test_rejected_listing_returns_to_review_after_edit(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner, ['type' => 'sale', 'status' => 'rejected']);
        $this->actingAs($owner)->put(route('listings.update', $listing), $this->payload());
        $this->assertSame('pending', $listing->fresh()->status);
    }

    public function test_owner_can_delete_and_photos_are_removed(): void
    {
        Storage::fake('public');
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner, ['type' => 'sale']);
        $path = UploadedFile::fake()->image('x.jpg')->store('bikes', 'public');
        $listing->bike->images()->create(['image_path' => $path]);

        $this->actingAs($owner)->delete(route('listings.destroy', $listing))->assertRedirect(route('dashboard'));
        $this->assertSame(0, Listing::count());
        $this->assertSame(0, Bike::count());
        Storage::disk('public')->assertMissing($path);
    }

    public function test_listing_with_upcoming_confirmed_booking_cannot_be_deleted(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner);
        $this->makeBooking($listing, $this->makeUser(), 3, 6);
        $this->actingAs($owner)->delete(route('listings.destroy', $listing))->assertSessionHas('err');
        $this->assertSame(1, Listing::count());
    }

    public function test_sale_listing_can_be_marked_sold(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner, ['type' => 'sale']);
        $this->actingAs($owner)->patch(route('listings.sold', $listing))->assertSessionHas('ok');
        $this->assertSame('sold', $listing->fresh()->status);
    }

    public function test_pending_listing_is_hidden_from_the_public_but_visible_to_its_owner(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner, ['status' => 'pending']);
        $this->get(route('bikes.show', $listing))->assertNotFound();
        $this->get('/rent')->assertDontSee('Yamaha R15');
        $this->actingAs($owner)->get(route('bikes.show', $listing))->assertOk();
    }

    public function test_buy_page_filters_by_brand_and_price(): void
    {
        $owner = $this->makeUser();
        $this->makeListing($owner, ['type' => 'sale', 'brand' => 'Suzuki', 'model' => 'Gixxer', 'price' => 300000]);
        $this->makeListing($owner, ['type' => 'sale', 'brand' => 'Honda', 'model' => 'Hornet', 'price' => 200000]);
        $this->get('/buy?brand=Suzuki')->assertSee('Gixxer')->assertDontSee('Hornet');
        $this->get('/buy?max_price=250000')->assertSee('Hornet')->assertDontSee('Gixxer');
    }

    public function test_user_can_send_an_enquiry_and_report(): void
    {
        $seller = $this->makeUser();
        $buyer = $this->makeUser();
        $listing = $this->makeListing($seller, ['type' => 'sale']);

        $this->actingAs($buyer)->post(route('enquiries.store', $listing), ['message' => 'Is it still available?'])->assertSessionHas('ok');
        $this->assertSame(1, $listing->enquiries()->count());

        $this->actingAs($buyer)->post(route('reports.store', $listing), ['reason' => 'Photos look copied from another ad'])->assertSessionHas('ok');
        $this->actingAs($buyer)->post(route('reports.store', $listing), ['reason' => 'Photos look copied from another ad'])->assertSessionHas('err');
        $this->assertSame(1, $listing->reports()->count());

        $this->actingAs($seller)->post(route('enquiries.store', $listing), ['message' => 'Enquiring about my own bike'])->assertForbidden();
    }
}
