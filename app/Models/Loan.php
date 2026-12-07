<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'loan_amount',
        'duration',
        'duration_type',
        'duration_months',
        'annual_interest_rate',
        'start_date',
        'monthly_emi',
        'total_payment',
        'total_interest',
    ];

    protected function casts(): array
    {
        return [
            'loan_amount' => 'decimal:2',
            'annual_interest_rate' => 'decimal:4',
            'start_date' => 'date',
            'monthly_emi' => 'decimal:2',
            'total_payment' => 'decimal:2',
            'total_interest' => 'decimal:2',
        ];
    }
}