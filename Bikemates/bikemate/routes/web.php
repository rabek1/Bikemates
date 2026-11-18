<?php
use App\Http\Controllers\{AuthController, BikeController, DashboardController, HomeController, ProfileController};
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

    // Placeholders for upcoming tasks
    Route::get("/sell", fn () => view("pages.soon", ["title" => "Sell a Bike", "task" => 4]))->name("sell");
});
Route::middleware(["auth", "admin"])->get("/admin", fn () => view("pages.soon", ["title" => "Admin Panel", "task" => 6]))->name("admin");
