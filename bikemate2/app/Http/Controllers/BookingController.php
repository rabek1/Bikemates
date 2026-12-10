<?php
namespace App\Http\Controllers;
use App\Models\{Bike, Listing, RentalBooking};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate};

/** Task 5: rental requests and the owner's confirm / reject workflow (FR-9 to FR-12). */
class BookingController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        abort_unless($listing->type === 'rent' && $listing->status === 'active', 404);
        $listing->loadMissing('bike');
        abort_if($listing->bike->owner_id === $request->user()->id, 403, 'You cannot book your own bike.');

        $data = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date'   => ['required', 'date_format:Y-m-d', 'after:start_date'],
        ], [
            'start_date.after_or_equal' => 'The pickup date cannot be in the past.',
            'end_date.after'            => 'The return date must be after the pickup date.',
        ]);

        $start = Carbon::createFromFormat('Y-m-d', $data['start_date'])->startOfDay();
        $end   = Carbon::createFromFormat('Y-m-d', $data['end_date'])->startOfDay();

        if (RentalBooking::conflicts($listing->bike_id, $start, $end)) {
            return back()->withInput()->withErrors(['start_date' => 'This bike is already booked for part of those dates. Please choose other dates.']);
        }

        $duplicate = RentalBooking::where('bike_id', $listing->bike_id)
            ->where('renter_id', $request->user()->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', '<', $end->toDateString())
            ->where('end_date', '>', $start->toDateString())
            ->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors(['start_date' => 'You already have a request for this bike on overlapping dates.']);
        }

        $days = (int) $start->diffInDays($end);
        RentalBooking::create([
            'bike_id'     => $listing->bike_id,
            'renter_id'   => $request->user()->id,
            'start_date'  => $start,
            'end_date'    => $end,
            'total_price' => $days * (float) $listing->price, // BR-4: always priced on the server
            'status'      => 'pending',
        ]);

        return redirect()->route('dashboard')->with('ok', "Booking request sent for {$days} day(s). The owner will confirm it.");
    }

    public function confirm(RentalBooking $booking)
    {
        Gate::authorize('manage', $booking);

        // Lock the bike row so two simultaneous confirmations cannot both succeed (NFR reliability)
        $result = DB::transaction(function () use ($booking) {
            Bike::whereKey($booking->bike_id)->lockForUpdate()->first();
            $fresh = RentalBooking::lockForUpdate()->findOrFail($booking->id);

            if ($fresh->status !== 'pending') return 'not-pending';
            if (RentalBooking::conflicts($fresh->bike_id, $fresh->start_date, $fresh->end_date, $fresh->id)) return 'conflict';

            $fresh->update(['status' => 'confirmed']);
            return 'ok';
        });

        return match ($result) {
            'ok'          => back()->with('ok', 'Booking confirmed. The renter can now see the update.'),
            'conflict'    => back()->with('err', 'These dates overlap a booking you already confirmed. Reject this request instead.'),
            default       => back()->with('err', 'This request is no longer pending.'),
        };
    }

    public function reject(RentalBooking $booking)
    {
        Gate::authorize('manage', $booking);
        if ($booking->status !== 'pending') return back()->with('err', 'Only pending requests can be rejected.');
        $booking->update(['status' => 'rejected']);
        return back()->with('ok', 'Request rejected.');
    }

    public function cancel(RentalBooking $booking)
    {
        Gate::authorize('cancel', $booking);
        if (! in_array($booking->status, ['pending', 'confirmed'])) return back()->with('err', 'This booking can no longer be cancelled.');
        $booking->update(['status' => 'cancelled']); // frees the dates again (BR-5)
        return back()->with('ok', 'Booking cancelled.');
    }
}
