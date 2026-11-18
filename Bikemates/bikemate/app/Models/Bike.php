<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Bike extends Model
{
    protected $fillable = ["owner_id", "brand", "model", "year", "mileage", "engine_cc", "condition", "location"];
    public function owner() { return $this->belongsTo(User::class, "owner_id"); }
    public function listings() { return $this->hasMany(Listing::class); }
    public function images() { return $this->hasMany(BikeImage::class); }
    public function bookings() { return $this->hasMany(RentalBooking::class); }
    public function getTitleAttribute(): string { return "{$this->brand} {$this->model} {$this->year}"; }
}
