<?php
namespace App\Http\Controllers;
use App\Models\{Listing, RentalBooking, Report, User};
use Illuminate\Http\Request;

/** Task 6: moderation of listings, users and reports (FR-15, FR-16). Routes are behind auth + admin. */
class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'stats' => [
                'Users'             => User::count(),
                'Active listings'   => Listing::where('status', 'active')->count(),
                'Pending listings'  => Listing::where('status', 'pending')->count(),
                'Open reports'      => Report::where('status', 'open')->count(),
                'Pending bookings'  => RentalBooking::where('status', 'pending')->count(),
                'Confirmed bookings' => RentalBooking::where('status', 'confirmed')->count(),
            ],
            'pending' => Listing::with('bike.owner')->where('status', 'pending')->latest()->take(5)->get(),
        ]);
    }

    public function listings(Request $request)
    {
        $status = in_array($request->status, ['all', 'pending', 'active', 'rejected', 'sold']) ? $request->status : 'pending';
        $listings = Listing::with('bike.owner')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.listings', compact('listings', 'status'));
    }

    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'active']);
        return back()->with('ok', 'Listing approved and now visible to everyone.');
    }

    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'rejected']);
        return back()->with('ok', 'Listing rejected. The owner can edit it and resubmit.');
    }

    public function destroyListing(Listing $listing)
    {
        $listing->remove();
        return back()->with('ok', 'Listing deleted.');
    }

    public function users(Request $request)
    {
        $users = User::withCount('bikes')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))
            ->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function toggleUser(Request $request, User $user)
    {
        if ($user->is($request->user())) return back()->with('err', 'You cannot suspend your own account.');
        $user->update(['status' => $user->isActive() ? 'suspended' : 'active']);
        return back()->with('ok', $user->isActive() ? "{$user->name} was reactivated." : "{$user->name} was suspended.");
    }

    public function reports(Request $request)
    {
        $status = in_array($request->status, ['all', 'open', 'resolved', 'dismissed']) ? $request->status : 'open';
        $reports = Report::with(['reporter', 'listing.bike'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.reports', compact('reports', 'status'));
    }

    /** Upholds the report: the listing is rejected and every open report on it is closed. */
    public function resolveReport(Report $report)
    {
        $report->listing?->update(['status' => 'rejected']);
        Report::where('listing_id', $report->listing_id)->where('status', 'open')->update(['status' => 'resolved']);
        return back()->with('ok', 'Report resolved and the listing was taken down.');
    }

    public function dismissReport(Report $report)
    {
        $report->update(['status' => 'dismissed']);
        return back()->with('ok', 'Report dismissed.');
    }
}
