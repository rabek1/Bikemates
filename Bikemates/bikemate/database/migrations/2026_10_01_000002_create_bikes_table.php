<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("bikes", function (Blueprint $t) {
            $t->id();
            $t->foreignId("owner_id")->constrained("users")->cascadeOnDelete();
            $t->string("brand", 60);
            $t->string("model", 80);
            $t->unsignedSmallInteger("year");
            $t->unsignedInteger("mileage")->default(0);
            $t->unsignedSmallInteger("engine_cc")->nullable();
            $t->enum("condition", ["new", "excellent", "good", "fair"])->default("good");
            $t->string("location", 80);
            $t->timestamps();
            $t->index(["brand", "model"]);
        });
        Schema::create("listings", function (Blueprint $t) {
            $t->id();
            $t->foreignId("bike_id")->constrained()->cascadeOnDelete();
            $t->enum("type", ["sale", "rent"]);
            $t->decimal("price", 12, 2)->comment("Asking price (sale) or daily rate (rent), BDT");
            $t->text("description")->nullable();
            $t->enum("status", ["pending", "active", "rejected", "sold"])->default("pending");
            $t->timestamps();
            $t->index(["type", "status", "price"]);
        });
        Schema::create("bike_images", function (Blueprint $t) {
            $t->id();
            $t->foreignId("bike_id")->constrained()->cascadeOnDelete();
            $t->string("image_path");
            $t->timestamps();
        });
        Schema::create("rental_bookings", function (Blueprint $t) {
            $t->id();
            $t->foreignId("bike_id")->constrained()->cascadeOnDelete();
            $t->foreignId("renter_id")->constrained("users")->cascadeOnDelete();
            $t->date("start_date");
            $t->date("end_date");
            $t->decimal("total_price", 12, 2);
            $t->enum("status", ["pending", "confirmed", "rejected", "cancelled"])->default("pending");
            $t->timestamps();
            $t->index(["bike_id", "status", "start_date", "end_date"]);
        });
        Schema::create("reports", function (Blueprint $t) {
            $t->id();
            $t->foreignId("reporter_id")->constrained("users")->cascadeOnDelete();
            $t->foreignId("listing_id")->constrained()->cascadeOnDelete();
            $t->string("reason", 500);
            $t->enum("status", ["open", "resolved", "dismissed"])->default("open");
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (["reports", "rental_bookings", "bike_images", "listings", "bikes"] as $table) Schema::dropIfExists($table);
    }
};
