<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = ["bike_id", "type", "price", "description", "status"];
    protected function casts(): array { return ["price" => "decimal:2"]; }
    public function bike() { return $this->belongsTo(Bike::class); }
    public function reports() { return $this->hasMany(Report::class); }
    public function scopeActive($q) { return $q->where("status", "active"); }
    public function getPriceLabelAttribute(): string
    {
        return "৳ " . number_format($this->price) . ($this->type === "rent" ? " / day" : "");
    }
}
