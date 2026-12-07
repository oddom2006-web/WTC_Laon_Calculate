<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use Carbon\Carbon;

class LoanController extends Controller
{
    // Display Loan Calculator Form
    public function index()
    {
        return view('loans.index');
    }

    // Calculate Loan
    public function calculate(Request $request)
    {
        // 1. Validate User Input
        $validated = $request->validate([
            'loan_amount' => 'required|numeric|min:0.01',
            'duration' => 'required|integer|min:1|max:600',
            'duration_type' => 'required|in:year,month',
            'annual_interest_rate' => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
        ]);

        // 2. Get Input Values
        $loanAmount = (float) $validated['loan_amount'];
        $duration = (int) $validated['duration'];
        $annualRate = (float) $validated['annual_interest_rate'];

        // 3. Convert Duration into Months
        $months = $validated['duration_type'] === 'year'
            ? $duration * 12
            : $duration;

        // 4. Calculate Monthly Interest Rate
        $monthlyRate = $annualRate / 12 / 100;

        // 5. Calculate EMI
        if ($monthlyRate == 0) {
            $emi = $loanAmount / $months;
        } else {
            $emi = (
                $loanAmount *
                $monthlyRate *
                pow(1 + $monthlyRate, $months)
            ) / (
                pow(1 + $monthlyRate, $months) - 1
            );
        }

        $emi = round($emi, 2);

        // 6. Generate Payment Schedule
        $balance = $loanAmount;
        $schedule = [];

        $totalPayment = 0;
        $totalInterest = 0;

        $startDate = Carbon::parse($validated['start_date']);

        for ($i = 1; $i <= $months; $i++) {

            // Calculate monthly interest
            $interest = round($balance * $monthlyRate, 2);

            // Calculate principal
            $principal = round($emi - $interest, 2);

            // Adjust final payment to clear remaining balance
            if ($principal >= $balance) {
                $principal = $balance;
                $payment = round($principal + $interest, 2);
            } else {
                $payment = $emi;
            }

            // Update remaining balance
            $balance = round($balance - $principal, 2);

            // Calculate payment date
            $paymentDate = $startDate->copy()
                ->addMonthsNoOverflow($i);

            // Store schedule information
            $schedule[] = [
                'month' => $i,
                'payment_date' => $paymentDate->format('Y-m-d'),
                'payment' => $payment,
                'principal' => $principal,
                'interest' => $interest,
                'balance' => $balance,
            ];

            $totalPayment += $payment;
            $totalInterest += $interest;
        }

        // 7. Save Loan Information into MySQL
        $loan = Loan::create([
            'loan_amount' => $loanAmount,
            'duration' => $duration,
            'duration_type' => $validated['duration_type'],
            'duration_months' => $months,
            'annual_interest_rate' => $annualRate,
            'start_date' => $validated['start_date'],
            'monthly_emi' => $emi,
            'total_payment' => round($totalPayment, 2),
            'total_interest' => round($totalInterest, 2),
        ]);

        // 8. Display Results
        return view('loans.result', compact(
            'loan',
            'schedule'
        ));
    }
}