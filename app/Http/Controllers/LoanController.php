<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Carbon\CarbonInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
        // 1. Validate user input
        $validated = $request->validate([
            'loan_amount' => 'required|numeric|min:1|max:1000000000',
            'duration' => 'required|integer|min:1|max:600',
            'duration_type' => 'required|in:year,month',
            'annual_interest_rate' => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
        ]);

        // 2. Get input values
        $loanAmount = round((float) $validated['loan_amount'], 2);
        $duration = (int) $validated['duration'];
        $annualRate = (float) $validated['annual_interest_rate'];

        // 3. Convert duration into months
        $months = $validated['duration_type'] === 'year' ? $duration * 12 : $duration;

        // Limit to 600 months (50 years)
        if ($months > 600) {
            throw ValidationException::withMessages([
                'duration' => 'Duration cannot be more than 600 months (50 years).',
            ]);
        }

        // 4. Calculate EMI and payment schedule
        $result = $this->buildSchedule(
            $loanAmount,
            $months,
            $annualRate,
            Carbon::parse($validated['start_date'])
        );
        $schedule = $result['schedule'];

        // 5. Save loan information into MySQL
        $loan = Loan::create([
            'loan_amount' => $loanAmount,
            'duration' => $duration,
            'duration_type' => $validated['duration_type'],
            'duration_months' => $months,
            'annual_interest_rate' => $annualRate,
            'start_date' => $validated['start_date'],
            'monthly_emi' => $result['emi'],
            'total_payment' => round(collect($schedule)->sum('payment'), 2),
            'total_interest' => round(collect($schedule)->sum('interest'), 2),
        ]);

        // 6. Display results
        return view('loans.result', compact('loan', 'schedule'));
    }

    // List saved loans, newest first, 10 per page
    public function history()
    {
        $loans = Loan::latest()->simplePaginate(10);

        return view('loans.history', compact('loans'));
    }

    // Rebuild the schedule of a saved loan (the schedule is not stored)
    public function show(Loan $loan)
    {
        $schedule = $this->buildSchedule(
            (float) $loan->loan_amount,
            (int) $loan->duration_months,
            (float) $loan->annual_interest_rate,
            $loan->start_date
        )['schedule'];

        return view('loans.result', compact('loan', 'schedule'));
    }

    // EMI logic, shared by calculate() and show()
    private function buildSchedule(float $amount, int $months, float $annualRate, CarbonInterface $startDate): array
    {
        $monthlyRate = $annualRate / 12 / 100;

        if ($monthlyRate == 0) {
            $emi = $amount / $months;
        } else {
            $factor = pow(1 + $monthlyRate, $months);
            $emi = $amount * $monthlyRate * $factor / ($factor - 1);
        }
        $emi = round($emi, 2);

        $balance = $amount;
        $schedule = [];

        for ($i = 1; $i <= $months; $i++) {
            $interest = round($balance * $monthlyRate, 2);
            $principal = round($emi - $interest, 2);

            // The last month pays off whatever is left
            if ($i === $months || $principal >= $balance) {
                $principal = $balance;
            }

            $balance = round($balance - $principal, 2);

            $schedule[] = [
                'month' => $i,
                'payment_date' => $startDate->copy()->addMonthsNoOverflow($i)->format('Y-m-d'),
                'payment' => round($principal + $interest, 2),
                'principal' => $principal,
                'interest' => $interest,
                'balance' => $balance,
            ];
        }

        return ['emi' => $emi, 'schedule' => $schedule];
    }
}
