<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ["name", "email", "phone", "password", "role", "status"];
    protected $hidden = ["password", "remember_token"];
    protected function casts(): array { return ["password" => "hashed"]; }

    public function bikes() { return $this->hasMany(Bike::class, "owner_id"); }
    public function bookings() { return $this->hasMany(RentalBooking::class, "renter_id"); }
    public function isAdmin(): bool { return $this->role === "admin"; }
    public function isActive(): bool { return $this->status === "active"; }
}
