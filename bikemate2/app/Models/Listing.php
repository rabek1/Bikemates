<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Listing extends Model
{
    protected $fillable = ["bike_id", "type", "price", "description", "status"];
    protected function casts(): array { return ["price" => "decimal:2"]; }
    public function bike() { return $this->belongsTo(Bike::class); }
    public function reports() { return $this->hasMany(Report::class); }
    public function enquiries() { return $this->hasMany(Enquiry::class); }
    public function scopeActive($q) { return $q->where("status", "active"); }
    public function getPriceLabelAttribute(): string
    {
        return "৳ " . number_format($this->price) . ($this->type === "rent" ? " / day" : "");
    }

    /** True when a confirmed booking has not finished yet (blocks deletion by the owner). */
    public function hasUpcomingBookings(): bool
    {
        return $this->bike->bookings()
            ->where('status', 'confirmed')
            ->where('end_date', '>=', now()->toDateString())
            ->exists();
    }

    /** Deletes the listing, and the bike with its photos when no other listing uses it. */
    public function remove(): void
    {
        $bike = $this->bike;
        $paths = [];
        DB::transaction(function () use ($bike, &$paths) {
            $this->delete();
            if (! $bike->listings()->exists()) {
                $paths = $bike->images()->pluck('image_path')->all();
                $bike->delete(); // images and bookings cascade in the database
            }
        });
        if ($paths) Storage::disk('public')->delete($paths);
    }
}
