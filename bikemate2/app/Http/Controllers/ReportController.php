<?php
namespace App\Http\Controllers;
use App\Models\{Listing, Report};
use Illuminate\Http\Request;

/** FR-14: report a suspicious listing for admin review. */
class ReportController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        abort_unless($listing->status === 'active', 404);
        $data = $request->validate(['reason' => ['required', 'string', 'min:10', 'max:500']]);

        $already = Report::where('reporter_id', $request->user()->id)->where('listing_id', $listing->id)->where('status', 'open')->exists();
        if ($already) return back()->with('err', 'You have already reported this listing. An administrator will review it.');

        Report::create(['reporter_id' => $request->user()->id, 'listing_id' => $listing->id, 'reason' => $data['reason'], 'status' => 'open']);
        return back()->with('ok', 'Thank you. An administrator will review this listing.');
    }
}
