<?php
namespace App\Http\Controllers;
use App\Models\{Enquiry, Listing, RentalBooking};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $owned = fn ($q) => $q->where('owner_id', $user->id);

        return view('dashboard', [
            'listings'  => Listing::with('bike')->whereHas('bike', $owned)->latest()->get(),
            'bookings'  => $user->bookings()->with('bike.owner')->latest()->get(),               // my rentals (as renter)
            'requests'  => RentalBooking::with(['bike', 'renter'])->whereHas('bike', $owned)->latest()->get(), // requests for my bikes
            'enquiries' => Enquiry::with(['listing.bike', 'sender'])->whereHas('listing.bike', $owned)->latest()->take(20)->get(),
        ]);
    }
}
