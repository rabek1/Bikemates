<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;

/** FR-13: a buyer sends the seller an enquiry from the listing page. */
class EnquiryController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        abort_unless($listing->type === 'sale' && $listing->status === 'active', 404);
        $listing->loadMissing('bike');
        abort_if($listing->bike->owner_id === $request->user()->id, 403, 'You cannot enquire about your own listing.');

        $data = $request->validate(['message' => ['required', 'string', 'min:10', 'max:1000']]);
        $listing->enquiries()->create(['sender_id' => $request->user()->id, 'message' => $data['message']]);

        return back()->with('ok', 'Your enquiry was sent. The seller can reply by phone or email.');
    }
}
