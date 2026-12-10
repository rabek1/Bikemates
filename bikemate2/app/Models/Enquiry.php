<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = ['listing_id', 'sender_id', 'message'];
    public function listing() { return $this->belongsTo(Listing::class); }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
}
