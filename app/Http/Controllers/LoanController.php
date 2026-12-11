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
        // 1.Validate User Input
        $validated = $request->validate([
            'loan_amount' => 'required|numeric|min:0.01',
            'duration' => 'required|integer|min:1|max:600',
            'duration_type' => 'required|in:year,month',
            'annual_interest_rate' => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
        ]);

        // 2.Get Input Values
        $loanAmount = (float) $validated['loan_amount'];
        $duration = (int) $validated['duration'];
        $annualRate = (float) $validated['annual_interest_rate'];

        // 3.Convert Duration into Months
        $months = $validated['duration_type'] === 'year'
            ? $duration * 12
            : $duration;

        // 4.Calculate Monthly Interest Rate
        $monthlyRate = $annualRate / 12 / 100;

        // 5.Calculate EMI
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

        // 6.Generate Payment Schedule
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

        // 8.Display Results
        return view('loans.result', compact(
            'loan',
            'schedule'
        ));
    }
        // Display All Loan History
    public function history()
    {
        $loans = Loan::orderBy('id', 'asc')->paginate(10);

        return view('loans.history', compact('loans'));
    }

        // Display Individual Loan Details
    public function show(Loan $loan)
    {
        $loanAmount = (float) $loan->loan_amount;
        $annualRate = (float) $loan->annual_interest_rate;
        $months = $loan->duration_months;

        $monthlyRate = $annualRate / 12 / 100;

        $emi = (float) $loan->monthly_emi;

        $balance = $loanAmount;
        $schedule = [];

        $startDate = Carbon::parse($loan->start_date);

        for ($i = 1; $i <= $months; $i++) {

            $interest = round($balance * $monthlyRate, 2);

            $principal = round($emi - $interest, 2);

            if ($principal >= $balance) {
                $principal = $balance;
                $payment = round($principal + $interest, 2);
            } else {
                $payment = $emi;
            }

            $balance = round($balance - $principal, 2);

            $paymentDate = $startDate->copy()
                ->addMonthsNoOverflow($i);

            $schedule[] = [
                'month' => $i,
                'payment_date' => $paymentDate->format('Y-m-d'),
                'payment' => $payment,
                'principal' => $principal,
                'interest' => $interest,
                'balance' => $balance,
            ];
        }

        return view('loans.result', compact('loan', 'schedule'));
    }
        // Delete Loan
    public function destroy(Loan $loan)
    {
        $loan->delete();

        return redirect()
            ->route('loans.history')
            ->with('success', 'Loan deleted successfully!');
    }
        // Display Dashboard
    public function dashboard()
    {
        // Get all loan records
        $loans = Loan::latest()->get(); 

        // Calculate summary statistics
        $totalLoans = $loans->count();

        $totalLoanAmount = $loans->sum('loan_amount');

        $totalInterest = $loans->sum('total_interest');

        $totalPayment = $loans->sum('total_payment');

        // Get recent loans
        $recentLoans = Loan::orderByDesc('id')
            ->take(5)
            ->get()
            ->sortBy('id')
            ->values();

        // Prepare monthly statistics for the last 6 months
        $monthlyLabels = [];
        $monthlyLoanAmounts = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = now()->startOfMonth()->subMonths($i);

            $monthlyLabels[] = $date->format('M Y');

            $monthlyLoanAmounts[] = $loans
                ->filter(function ($loan) use ($date) {

                    return $loan->created_at->format('Y-m') === $date->format('Y-m');

                })
                ->sum('loan_amount');
        }

        return view('loans.dashboard', compact(
            'totalLoans',
            'totalLoanAmount',
            'totalInterest',
            'totalPayment',
            'recentLoans',
            'monthlyLabels',
            'monthlyLoanAmounts'
        ));
    }
}