<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isDealer(): bool
    {
        return $this->role === 'dealer';
    }

    public function isMechanic(): bool
    {
        return $this->role === 'mechanic';
    }

    public function dealer()
    {
        return $this->hasOne(Dealer::class);
    }

    public function mechanic()
    {
        return $this->hasOne(Mechanic::class);
    }

    public function carListings()
    {
        return $this->hasMany(CarListing::class);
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
        return $this->hasMany(Inquiry::class, 'buyer_id');
    }

    public function importRequests()
    {
        return $this->hasMany(ImportRequest::class);
    }
}
