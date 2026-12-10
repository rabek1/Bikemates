<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BikeController extends Controller
{
    public function index(Request $request, string $type)
    {
        abort_unless(in_array($type, ["sale", "rent"]), 404);

        // Optional availability filter for rentals (hero search and rent page)
        $start = $this->parseDate($request->start_date);
        $end   = $this->parseDate($request->end_date);
        $byDates = $type === 'rent' && $start && $end && $end->gt($start);

        $q = Listing::active()->with("bike.images")->where("type", $type)
            ->whereHas("bike", function ($b) use ($request) {
                $b->when($request->brand, fn ($x, $v) => $x->where("brand", $v))
                  ->when($request->model, fn ($x, $v) => $x->where("model", "like", "%{$v}%"))
                  ->when($request->location, fn ($x, $v) => $x->where("location", $v));
            })
            ->when($request->min_price, fn ($x, $v) => $x->where("price", ">=", (float) $v))
            ->when($request->max_price, fn ($x, $v) => $x->where("price", "<=", (float) $v))
            ->when($byDates, fn ($x) => $x->whereDoesntHave('bike.bookings', fn ($b) => $b
                ->where('status', 'confirmed')
                ->where('start_date', '<', $end->toDateString())
                ->where('end_date', '>', $start->toDateString())));

        $q = match ($request->sort) {
            "price_asc" => $q->orderBy("price"),
            "price_desc" => $q->orderByDesc("price"),
            default => $q->latest(),
        };

        $options = Listing::active()->where("type", $type)->join("bikes", "bikes.id", "=", "listings.bike_id");
        return view("bikes.index", [
            "type" => $type,
            "listings" => $q->paginate(9)->withQueryString(),
            "brands" => (clone $options)->distinct()->orderBy("brand")->pluck("brand"),
            "locations" => (clone $options)->distinct()->orderBy("location")->pluck("location"),
        ]);
    }

    public function show(Request $request, Listing $listing)
    {
        // Pending / rejected / sold listings are only visible to their owner and admins
        $isManager = $request->user() && Gate::forUser($request->user())->allows('update', $listing);
        abort_unless($listing->status === "active" || $isManager, 404);

        $listing->load("bike.images", "bike.owner");
        $booked = $listing->type === 'rent'
            ? $listing->bike->bookings()->where('status', 'confirmed')->where('end_date', '>=', now()->toDateString())->orderBy('start_date')->get()
            : collect();

        return view("bikes.show", ["listing" => $listing, "isManager" => $isManager, "booked" => $booked]);
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (! $value || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return null;
        try { return Carbon::createFromFormat('Y-m-d', $value)->startOfDay(); } catch (\Throwable) { return null; }
    }
}
