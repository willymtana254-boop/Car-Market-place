<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancingApplication extends Model
{
    protected $fillable = [
        'user_id', 'car_listing_id', 'requested_amount', 'down_payment',
        'loan_term_months', 'monthly_income', 'employment_status', 'status', 'notes',
    ];

    public function applicant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function listing()
    {
        return $this->belongsTo(CarListing::class, 'car_listing_id');
    }

    public function estimatedMonthlyPayment(): float
    {
        $principal = (float) $this->requested_amount - (float) $this->down_payment;
        $months = max(1, (int) $this->loan_term_months);
        $annualRate = 0.12; // placeholder flat rate until a real lender API is wired in
        $monthlyRate = $annualRate / 12;

        if ($monthlyRate === 0.0) {
            return round($principal / $months, 2);
        }

        $payment = $principal * ($monthlyRate * pow(1 + $monthlyRate, $months))
            / (pow(1 + $monthlyRate, $months) - 1);

        return round($payment, 2);
    }
}
