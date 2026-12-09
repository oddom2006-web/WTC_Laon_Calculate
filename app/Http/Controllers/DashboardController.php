<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $loans = Loan::latest()->get();

        // Total amount lent in each of the last 6 months
        $chart = collect(range(5, 0))->map(function ($i) use ($loans) {
            $month = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $month->format('M Y'),
                'total' => $loans->filter(fn ($loan) => $loan->created_at->isSameMonth($month))
                                 ->sum('loan_amount'),
            ];
        });

        return view('dashboard', [
            'totalLoans' => $loans->count(),
            'totalLent' => $loans->sum('loan_amount'),
            'totalInterest' => $loans->sum('total_interest'),
            'averageEmi' => $loans->avg('monthly_emi') ?? 0,
            'chart' => $chart,
            'maxTotal' => max($chart->max('total'), 1), // avoid dividing by zero
            'recent' => $loans->take(5),
        ]);
    }
}