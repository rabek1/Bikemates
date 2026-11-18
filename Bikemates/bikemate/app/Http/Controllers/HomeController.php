<?php
namespace App\Http\Controllers;
use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        $with = ["bike.images"];
        $active = fn () => Listing::active()->join("bikes", "bikes.id", "=", "listings.bike_id");

        return view("home", [
            "forSale" => Listing::active()->with($with)->where("type", "sale")->latest()->take(4)->get(),
            "forRent" => Listing::active()->with($with)->where("type", "rent")->latest()->take(4)->get(),
            "minRent" => Listing::active()->where("type", "rent")->min("price"),
            "locations" => $active()->distinct()->orderBy("location")->pluck("location"),
            "brandOptions" => $active()->distinct()->orderBy("brand")->pluck("brand"),
        ]);
    }
}
