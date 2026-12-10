<?php
namespace Database\Seeders;
use App\Models\{Bike, Enquiry, Listing, RentalBooking, Report, User};
use Illuminate\Database\Seeder;

/** Safe to run more than once: existing demo records are left alone. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@bikemate.test'], ['name' => 'BikeMate Admin', 'password' => 'Admin@123', 'role' => 'admin']);
        $seller = User::firstOrCreate(['email' => 'seller@bikemate.test'], ['name' => 'Seller', 'phone' => '01700000000', 'password' => 'Demo@1234', 'role' => 'provider']);
        $renter = User::firstOrCreate(['email' => 'renter@bikemate.test'], ['name' => 'Demo Renter', 'phone' => '01800000000', 'password' => 'Demo@1234', 'role' => 'user']);

        if (! Bike::where('owner_id', $seller->id)->exists()) {
            $rows = [
                ["Yamaha", "R15 V3", 2021, 14500, 155, "excellent", "Sylhet", "sale", 385000, "Single owner, full service history, smart key."],
                ["Honda", "CB Hornet 160R", 2020, 22000, 162, "good", "Dhaka", "sale", 245000, "Well maintained, new tyres, all papers updated."],
                ["Suzuki", "Gixxer SF", 2022, 8000, 155, "excellent", "Chattogram", "sale", 310000, "Low mileage, never raced, fresh paint."],
                ["Bajaj", "Pulsar N160", 2023, 3000, 160, "new", "Sylhet", "sale", 295000, "Almost new, dual-channel ABS."],
                ["Honda", "XBlade", 2021, 18000, 160, "good", "Sylhet", "rent", 1200, "Reliable city rider. Helmet included."],
                ["Yamaha", "FZS V3", 2022, 9500, 149, "excellent", "Dhaka", "rent", 1500, "Smooth and comfortable for day trips."],
                ["TVS", "Apache RTR 160", 2021, 16000, 160, "good", "Sylhet", "rent", 1100, "Great for tea-garden road trips."],
                ["Royal Enfield", "Classic 350", 2022, 7000, 349, "excellent", "Cox's Bazar", "rent", 3000, "Highway cruiser, weekend favourite."],
            ];
            foreach ($rows as [$brand, $model, $year, $km, $cc, $cond, $loc, $type, $price, $desc]) {
                $bike = Bike::create(["owner_id" => $seller->id, "brand" => $brand, "model" => $model, "year" => $year,
                    "mileage" => $km, "engine_cc" => $cc, "condition" => $cond, "location" => $loc]);
                Listing::create(["bike_id" => $bike->id, "type" => $type, "price" => $price, "description" => $desc, "status" => "active"]);
            }
        }

        // Demo data for the booking, moderation and report workflows
        $rental = Listing::where('type', 'rent')->where('status', 'active')->orderBy('id')->first();
        $sale   = Listing::where('type', 'sale')->where('status', 'active')->orderBy('id')->first();

        if ($rental && RentalBooking::count() === 0) {
            $start = now()->addDays(7)->startOfDay();
            RentalBooking::create(['bike_id' => $rental->bike_id, 'renter_id' => $renter->id, 'start_date' => $start, 'end_date' => $start->copy()->addDays(3),
                'total_price' => 3 * $rental->price, 'status' => 'confirmed']);
            RentalBooking::create(['bike_id' => $rental->bike_id, 'renter_id' => $renter->id, 'start_date' => $start->copy()->addDays(10), 'end_date' => $start->copy()->addDays(12),
                'total_price' => 2 * $rental->price, 'status' => 'pending']);
        }
        if (! Listing::where('status', 'pending')->exists()) {
            $bike = Bike::create(['owner_id' => $renter->id, 'brand' => 'Hero', 'model' => 'Hunk 150R', 'year' => 2019, 'mileage' => 31000,
                'engine_cc' => 150, 'condition' => 'fair', 'location' => 'Sylhet']);
            Listing::create(['bike_id' => $bike->id, 'type' => 'sale', 'price' => 140000, 'description' => 'Waiting for admin approval (demo).', 'status' => 'pending']);
        }
        if ($sale && Report::count() === 0) {
            Report::create(['reporter_id' => $renter->id, 'listing_id' => $sale->id, 'reason' => 'The mileage looks too low for the stated year (demo report).', 'status' => 'open']);
        }
        if ($sale && Enquiry::count() === 0) {
            Enquiry::create(['listing_id' => $sale->id, 'sender_id' => $renter->id, 'message' => 'Hi, is this bike still available? Can I see it this weekend?']);
        }
    }
}
