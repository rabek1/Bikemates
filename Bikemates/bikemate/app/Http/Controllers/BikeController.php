<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;

class BikeController extends Controller
{
    public function index(Request $request, string $type)
    {
        abort_unless(in_array($type, ["sale", "rent"]), 404);

        $q = Listing::active()->with("bike.images")->where("type", $type)
            ->whereHas("bike", function ($b) use ($request) {
                $b->when($request->brand, fn ($x, $v) => $x->where("brand", $v))
                  ->when($request->model, fn ($x, $v) => $x->where("model", "like", "%{$v}%"))
                  ->when($request->location, fn ($x, $v) => $x->where("location", $v));
            })
            ->when($request->min_price, fn ($x, $v) => $x->where("price", ">=", (float) $v))
            ->when($request->max_price, fn ($x, $v) => $x->where("price", "<=", (float) $v));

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

    public function show(Listing $listing)
    {
        abort_unless($listing->status === "active", 404);
        $listing->load("bike.images", "bike.owner");
        return view("bikes.show", ["listing" => $listing]);
    }
}
