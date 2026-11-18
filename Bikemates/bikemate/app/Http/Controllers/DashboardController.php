<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        return view("dashboard", [
            "listings" => Listing::with("bike")->whereHas("bike", fn ($b) => $b->where("owner_id", $user->id))->latest()->get(),
            "bookings" => $user->bookings()->with("bike")->latest()->get(),
        ]);
    }
}
