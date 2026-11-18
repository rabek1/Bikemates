<?php
namespace Database\Seeders;
use App\Models\{Bike, Listing, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(["name" => "BikeMate Admin", "email" => "admin@bikemate.test", "password" => "Admin@123", "role" => "admin"]);
        $demo = User::create(["name" => "Seller", "email" => "seller@bikemate.test", "phone" => "01700000000", "password" => "Demo@1234", "role" => "provider"]);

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
            $bike = Bike::create(["owner_id" => $demo->id, "brand" => $brand, "model" => $model, "year" => $year,
                "mileage" => $km, "engine_cc" => $cc, "condition" => $cond, "location" => $loc]);
            Listing::create(["bike_id" => $bike->id, "type" => $type, "price" => $price, "description" => $desc, "status" => "active"]);
        }
    }
}
