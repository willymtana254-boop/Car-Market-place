<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnershipRecord extends Model
{
    protected $fillable = [
        'car_listing_id', 'owner_name', 'owned_from', 'owned_to',
        'event_type', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'owned_from' => 'date',
            'owned_to' => 'date',
        ];
    }

    public function listing()
    {
        return $this->belongsTo(CarListing::class, 'car_listing_id');
    }
}
