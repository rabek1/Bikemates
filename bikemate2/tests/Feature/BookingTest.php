<?php
namespace Tests\Feature;
use App\Models\RentalBooking;
use Tests\TestCase;

class BookingTest extends TestCase
{
    private function book($renter, $listing, int $from, int $to)
    {
        return $this->actingAs($renter)->post(route('bookings.store', $listing), ['start_date' => $this->day($from), 'end_date' => $this->day($to)]);
    }

    public function test_guest_cannot_book(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->post(route('bookings.store', $listing), ['start_date' => $this->day(2), 'end_date' => $this->day(4)])->assertRedirect(route('login'));
    }

    public function test_renter_creates_pending_booking_priced_by_the_server(): void
    {
        $listing = $this->makeListing($this->makeUser(), ['price' => 1500]);
        $renter = $this->makeUser();
        $this->book($renter, $listing, 3, 6)->assertRedirect(route('dashboard'));

        $booking = RentalBooking::firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertEquals(4500, (float) $booking->total_price); // 3 days x 1500
        $this->assertSame($renter->id, $booking->renter_id);
    }

    public function test_return_date_must_follow_pickup_date(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->book($this->makeUser(), $listing, 5, 5)->assertSessionHasErrors('end_date');
        $this->book($this->makeUser(), $listing, 6, 4)->assertSessionHasErrors('end_date');
        $this->assertSame(0, RentalBooking::count());
    }

    public function test_pickup_date_cannot_be_in_the_past(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->book($this->makeUser(), $listing, -2, 2)->assertSessionHasErrors('start_date');
    }

    public function test_owner_cannot_book_their_own_bike(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner);
        $this->book($owner, $listing, 2, 4)->assertForbidden();
    }

    public function test_sale_listings_cannot_be_booked(): void
    {
        $listing = $this->makeListing($this->makeUser(), ['type' => 'sale']);
        $this->book($this->makeUser(), $listing, 2, 4)->assertNotFound();
    }

    public function test_overlapping_confirmed_booking_is_rejected(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->makeBooking($listing, $this->makeUser(), 10, 15, 'confirmed');

        $this->book($this->makeUser(), $listing, 12, 14)->assertSessionHasErrors('start_date');  // inside
        $this->book($this->makeUser(), $listing, 8, 11)->assertSessionHasErrors('start_date');   // overlaps the start
        $this->book($this->makeUser(), $listing, 14, 18)->assertSessionHasErrors('start_date');  // overlaps the end
        $this->book($this->makeUser(), $listing, 9, 16)->assertSessionHasErrors('start_date');   // surrounds it
        $this->assertSame(1, RentalBooking::count());
    }

    public function test_back_to_back_bookings_are_allowed(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->makeBooking($listing, $this->makeUser(), 10, 15, 'confirmed');
        $this->book($this->makeUser(), $listing, 15, 17)->assertSessionHasNoErrors(); // picks up on the return day
        $this->book($this->makeUser(), $listing, 7, 10)->assertSessionHasNoErrors();  // returns on the pickup day
        $this->assertSame(3, RentalBooking::count());
    }

    public function test_pending_and_cancelled_bookings_do_not_block_dates(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $this->makeBooking($listing, $this->makeUser(), 10, 15, 'pending');
        $this->makeBooking($listing, $this->makeUser(), 10, 15, 'cancelled');
        $this->book($this->makeUser(), $listing, 11, 13)->assertSessionHasNoErrors();
    }

    public function test_owner_confirms_and_renter_sees_the_status(): void
    {
        $owner = $this->makeUser();
        $renter = $this->makeUser();
        $listing = $this->makeListing($owner);
        $booking = $this->makeBooking($listing, $renter, 4, 6, 'pending');

        $this->actingAs($owner)->patch(route('bookings.confirm', $booking))->assertSessionHas('ok');
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->actingAs($renter)->get('/dashboard')->assertSee('Confirmed');
    }

    public function test_second_overlapping_request_cannot_be_confirmed(): void
    {
        $owner = $this->makeUser();
        $listing = $this->makeListing($owner);
        $first = $this->makeBooking($listing, $this->makeUser(), 4, 8, 'pending');
        $second = $this->makeBooking($listing, $this->makeUser(), 6, 9, 'pending');

        $this->actingAs($owner)->patch(route('bookings.confirm', $first))->assertSessionHas('ok');
        $this->actingAs($owner)->patch(route('bookings.confirm', $second))->assertSessionHas('err');
        $this->assertSame('pending', $second->fresh()->status);
    }

    public function test_owner_can_reject_a_pending_request(): void
    {
        $owner = $this->makeUser();
        $booking = $this->makeBooking($this->makeListing($owner), $this->makeUser(), 4, 6, 'pending');
        $this->actingAs($owner)->patch(route('bookings.reject', $booking))->assertSessionHas('ok');
        $this->assertSame('rejected', $booking->fresh()->status);
    }

    public function test_strangers_cannot_confirm_reject_or_cancel(): void
    {
        $booking = $this->makeBooking($this->makeListing($this->makeUser()), $this->makeUser(), 4, 6, 'pending');
        $stranger = $this->makeUser();
        $this->actingAs($stranger)->patch(route('bookings.confirm', $booking))->assertForbidden();
        $this->actingAs($stranger)->patch(route('bookings.reject', $booking))->assertForbidden();
        $this->actingAs($stranger)->patch(route('bookings.cancel', $booking))->assertForbidden();
        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_renter_can_cancel_and_the_dates_open_up_again(): void
    {
        $listing = $this->makeListing($this->makeUser());
        $renter = $this->makeUser();
        $booking = $this->makeBooking($listing, $renter, 10, 14, 'confirmed');

        $this->book($this->makeUser(), $listing, 11, 12)->assertSessionHasErrors('start_date');
        $this->actingAs($renter)->patch(route('bookings.cancel', $booking))->assertSessionHas('ok');
        $this->book($this->makeUser(), $listing, 11, 12)->assertSessionHasNoErrors();
    }

    public function test_rent_search_hides_bikes_booked_for_the_chosen_dates(): void
    {
        $owner = $this->makeUser();
        $busy = $this->makeListing($owner, ['model' => 'Busybike']);
        $this->makeListing($owner, ['model' => 'Freebike']);
        $this->makeBooking($busy, $this->makeUser(), 10, 14, 'confirmed');

        $this->get('/rent?start_date=' . $this->day(11) . '&end_date=' . $this->day(13))
            ->assertSee('Freebike')->assertDontSee('Busybike');
        $this->get('/rent?start_date=' . $this->day(20) . '&end_date=' . $this->day(22))
            ->assertSee('Freebike')->assertSee('Busybike');
    }
}
