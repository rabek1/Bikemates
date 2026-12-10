<?php
namespace App\Models;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class RentalBooking extends Model
{
    protected $fillable = ["bike_id", "renter_id", "start_date", "end_date", "total_price", "status"];
    protected function casts(): array { return ["start_date" => "date", "end_date" => "date"]; }
    public function bike() { return $this->belongsTo(Bike::class); }
    public function renter() { return $this->belongsTo(User::class, "renter_id"); }

    public function getDaysAttribute(): int
    {
        return (int) $this->start_date->diffInDays($this->end_date);
    }

    /**
     * Does a CONFIRMED booking for this bike overlap [start, end)?
     * The return day is free for the next renter, so touching ranges do not conflict.
     * Cancelled, rejected and pending bookings never block (BR-3, BR-5).
     */
    public static function conflicts(int $bikeId, CarbonInterface $start, CarbonInterface $end, ?int $ignoreId = null): bool
    {
        return static::where('bike_id', $bikeId)
            ->where('status', 'confirmed')
            ->when($ignoreId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->where('start_date', '<', $end->toDateString())
            ->where('end_date', '>', $start->toDateString())
            ->exists();
    }
}
