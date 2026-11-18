<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RentalBooking extends Model
{
    protected $fillable = ["bike_id", "renter_id", "start_date", "end_date", "total_price", "status"];
    protected function casts(): array { return ["start_date" => "date", "end_date" => "date"]; }
    public function bike() { return $this->belongsTo(Bike::class); }
    public function renter() { return $this->belongsTo(User::class, "renter_id"); }
}
