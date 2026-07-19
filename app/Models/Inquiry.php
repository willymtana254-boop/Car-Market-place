<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['car_listing_id', 'buyer_id', 'message', 'status'];

    public function listing()
    {
        return $this->belongsTo(CarListing::class, 'car_listing_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
