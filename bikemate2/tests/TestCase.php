<?php
namespace Tests;
use App\Models\{Bike, Listing, RentalBooking, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // tests must not depend on a built CSS bundle
    }

    protected function makeUser(array $attrs = []): User
    {
        static $n = 0;
        $n++;
        return User::create($attrs + ['name' => "User $n", 'email' => "user{$n}@test.local", 'password' => 'Password1', 'role' => 'user', 'status' => 'active']);
    }

    protected function makeAdmin(): User { return $this->makeUser(['role' => 'admin']); }

    protected function makeListing(User $owner, array $o = []): Listing
    {
        $bike = Bike::create(['owner_id' => $owner->id, 'brand' => $o['brand'] ?? 'Yamaha', 'model' => $o['model'] ?? 'R15', 'year' => 2021,
            'mileage' => 1000, 'engine_cc' => 155, 'condition' => 'good', 'location' => $o['location'] ?? 'Sylhet']);
        return $bike->listings()->create(['type' => $o['type'] ?? 'rent', 'price' => $o['price'] ?? 1000,
            'description' => 'Test listing', 'status' => $o['status'] ?? 'active']);
    }

    protected function makeBooking(Listing $listing, User $renter, int $fromDay, int $toDay, string $status = 'confirmed'): RentalBooking
    {
        return RentalBooking::create(['bike_id' => $listing->bike_id, 'renter_id' => $renter->id,
            'start_date' => now()->addDays($fromDay)->toDateString(), 'end_date' => now()->addDays($toDay)->toDateString(),
            'total_price' => ($toDay - $fromDay) * (float) $listing->price, 'status' => $status]);
    }

    protected function day(int $offset): string { return now()->addDays($offset)->toDateString(); }
}
