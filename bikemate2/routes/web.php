<?php
use App\Http\Controllers\{AdminController, AuthController, BikeController, BookingController, DashboardController, EnquiryController, HomeController, ListingController, ProfileController, ReportController};
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, "index"])->name("home");

// Public catalogue (FR-3, FR-4, FR-5)
Route::get("/buy", fn (\Illuminate\Http\Request $r) => app(BikeController::class)->index($r, "sale"))->name("buy");
Route::get("/rent", fn (\Illuminate\Http\Request $r) => app(BikeController::class)->index($r, "rent"))->name("rent");
Route::get("/bikes/{listing}", [BikeController::class, "show"])->name("bikes.show");

// Guest-only auth (FR-1, FR-2)
Route::middleware("guest")->group(function () {
    Route::get("/register", [AuthController::class, "showRegister"])->name("register");
    Route::post("/register", [AuthController::class, "register"]);
    Route::get("/login", [AuthController::class, "showLogin"])->name("login");
    Route::post("/login", [AuthController::class, "login"])->middleware("throttle:6,1");
});

Route::middleware("auth")->group(function () {
    Route::post("/logout", [AuthController::class, "logout"])->name("logout");
    Route::get("/dashboard", [DashboardController::class, "index"])->name("dashboard");
    Route::get("/profile", [ProfileController::class, "edit"])->name("profile");
    Route::put("/profile", [ProfileController::class, "update"])->name("profile.update");

    // Task 4: sell / rent-out listings (FR-6, FR-7, FR-8)
    Route::get("/sell", [ListingController::class, "create"])->name("sell");
    Route::post("/sell", [ListingController::class, "store"])->name("listings.store");
    Route::get("/listings/{listing}/edit", [ListingController::class, "edit"])->name("listings.edit");
    Route::put("/listings/{listing}", [ListingController::class, "update"])->name("listings.update");
    Route::delete("/listings/{listing}", [ListingController::class, "destroy"])->name("listings.destroy");
    Route::patch("/listings/{listing}/sold", [ListingController::class, "sold"])->name("listings.sold");

    // Task 5: bookings (FR-9 to FR-12)
    Route::post("/bikes/{listing}/book", [BookingController::class, "store"])->name("bookings.store");
    Route::patch("/bookings/{booking}/confirm", [BookingController::class, "confirm"])->name("bookings.confirm");
    Route::patch("/bookings/{booking}/reject", [BookingController::class, "reject"])->name("bookings.reject");
    Route::patch("/bookings/{booking}/cancel", [BookingController::class, "cancel"])->name("bookings.cancel");

    // Enquiries and reports (FR-13, FR-14)
    Route::post("/bikes/{listing}/enquire", [EnquiryController::class, "store"])->middleware("throttle:10,1")->name("enquiries.store");
    Route::post("/bikes/{listing}/report", [ReportController::class, "store"])->middleware("throttle:10,1")->name("reports.store");
});

// Task 6: administrator panel (FR-15, FR-16)
Route::middleware(["auth", "admin"])->group(function () {
    Route::get("/admin", [AdminController::class, "index"])->name("admin");
    Route::prefix("admin")->name("admin.")->group(function () {
        Route::get("/listings", [AdminController::class, "listings"])->name("listings");
        Route::patch("/listings/{listing}/approve", [AdminController::class, "approve"])->name("listings.approve");
        Route::patch("/listings/{listing}/reject", [AdminController::class, "reject"])->name("listings.reject");
        Route::delete("/listings/{listing}", [AdminController::class, "destroyListing"])->name("listings.destroy");
        Route::get("/users", [AdminController::class, "users"])->name("users");
        Route::patch("/users/{user}/toggle", [AdminController::class, "toggleUser"])->name("users.toggle");
        Route::get("/reports", [AdminController::class, "reports"])->name("reports");
        Route::patch("/reports/{report}/resolve", [AdminController::class, "resolveReport"])->name("reports.resolve");
        Route::patch("/reports/{report}/dismiss", [AdminController::class, "dismissReport"])->name("reports.dismiss");
    });
});
