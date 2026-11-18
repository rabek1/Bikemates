<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BikeImage extends Model
{
    protected $fillable = ["bike_id", "image_path"];
    public function bike() { return $this->belongsTo(Bike::class); }
}
