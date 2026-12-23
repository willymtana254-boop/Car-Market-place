<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'dealer_id', 'title', 'make', 'model', 'year', 'condition',
        'price', 'currency', 'vin', 'mileage', 'transmission', 'fuel_type',
        'body_type', 'color', 'location', 'description', 'status', 'is_featured',
        'is_verified', 'inspected_at', 'inspection_notes', 'inspection_score',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
            'inspected_at' => 'datetime',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class)->orderByDesc('is_primary');
    }

    public function ownershipRecords()
    {
        return $this->hasMany(OwnershipRecord::class)->orderBy('owned_from');
    }

    public function financingApplications()
    {
        return $this->hasMany(FinancingApplication::class);
    }

    public function insurancePolicies()
    {
        return $this->hasMany(InsurancePolicy::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('make', 'like', "%{$term}%")
                ->orWhere('model', 'like', "%{$term}%");
        });
    }

    public function scopePriceBetween($query, ?float $min, ?float $max)
    {
        if ($min !== null) {
            $query->where('price', '>=', $min);
        }
        if ($max !== null) {
            $query->where('price', '<=', $max);
        }

        return $query;
    }

    public function scopeVerifiedOnly($query, bool $verifiedOnly)
    {
        return $verifiedOnly ? $query->where('is_verified', true) : $query;
    }
}
