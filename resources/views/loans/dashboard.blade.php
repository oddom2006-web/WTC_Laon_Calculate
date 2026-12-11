@extends('layouts.app')

@section('title', 'Loan Dashboard')

@section('content')

<!-- Dashboard Heading -->
<div class="mb-4">

    <h2 class="section-title">
        <i class="bi bi-speedometer2 text-primary"></i>
        Dashboard
    </h2>

    <p class="text-muted">
        Overview of loan management system
    </p>

</div>


<!-- Statistics Cards -->
<div class="row g-3 mb-4">

    <!-- Total Loans -->
    <div class="col-md-6 col-lg-3">

        <div class="card p-3">

            <div class="d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-1">Total Loans</p>

                    <h3 class="fw-bold">
                        {{ $totalLoans }}
                    </h3>
                </div>

                <i class="bi bi-file-earmark-text fs-2 text-primary"></i>

            </div>

        </div>

    </div>


    <!-- Total Loan Amount -->
    <div class="col-md-6 col-lg-3">

        <div class="card p-3">

            <div class="d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-1">Total Loan Amount</p>

                    <h3 class="fw-bold">
                        ${{ number_format($totalLoanAmount, 2) }}
                    </h3>
                </div>

                <i class="bi bi-cash-stack fs-2 text-success"></i>

            </div>

        </div>

    </div>


    <!-- Total Interest -->
    <div class="col-md-6 col-lg-3">

        <div class="card p-3">

            <div class="d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-1">Total Interest Earned</p>

                    <h3 class="fw-bold">
                        ${{ number_format($totalInterest, 2) }}
                    </h3>
                </div>

                <i class="bi bi-graph-up-arrow fs-2 text-warning"></i>

            </div>

        </div>

    </div>


    <!-- Total Payment -->
    <div class="col-md-6 col-lg-3">

        <div class="card p-3">

            <div class="d-flex justify-content-between">

                <div>
                    <p class="text-muted mb-1">Expected Repayment</p>

                    <h3 class="fw-bold">
                        ${{ number_format($totalPayment, 2) }}
                    </h3>
                </div>

                <i class="bi bi-wallet2 fs-2 text-danger"></i>

            </div>

        </div>

    </div>

</div>


<!-- Charts -->
<div class="row g-3 mb-4">

    <!-- Monthly Loan Chart -->
    <div class="col-lg-8">

        <div class="card p-4">

            <h5 class="section-title mb-3">
                Monthly Loan Statistics
            </h5>

            <canvas id="loanChart"></canvas>

        </div>

    </div>


    <!-- Loan Summary Chart -->
    <div class="col-lg-4">

        <div class="card p-4">

            <h5 class="section-title mb-3">
                Loan Summary
            </h5>

            <canvas id="summaryChart"></canvas>

        </div>

    </div>

</div>


<!-- Recent Loans -->
<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5 class="section-title mb-0">
            Recent Loans
        </h5>

        <a href="{{ route('loans.history') }}"
           class="btn btn-sm btn-outline-primary">

            View All

        </a>

    </div>


    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>ID</th>
                    <th>Loan Amount</th>
                    <th>Interest Rate</th>
                    <th>Monthly EMI</th>
                    <th>Total Interest</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($recentLoans as $loan)

                    <tr>

                        <td>#{{ $loan->id }}</td>

                        <td class="fw-bold">
                            ${{ number_format($loan->loan_amount, 2) }}
                        </td>

                        <td>
                            {{ number_format((float) $loan->annual_interest_rate, 2) }}%
                        </td>

                        <td class="text-primary fw-bold">
                            ${{ number_format($loan->monthly_emi, 2) }}
                        </td>

                        <td class="text-success">
                            ${{ number_format($loan->total_interest, 2) }}
                        </td>

                        <td>

                            <a href="{{ route('loans.show', $loan->id) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-eye"></i>
                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center text-muted py-4">

                            No loan records available.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    // Monthly Loan Statistics
    const loanLabels = @json($monthlyLabels);

    const loanAmounts = @json($monthlyLoanAmounts);

    new Chart(document.getElementById('loanChart'), {

        type: 'bar',

        data: {

            labels: loanLabels,

            datasets: [{

                label: 'Loan Amount ($)',

                data: loanAmounts,

                backgroundColor: '#2563eb',

                borderRadius: 6

            }]

        },

        options: {

            responsive: true,

            plugins: {

                legend: {
                    display: false
                }

            },

            scales: {

                y: {
                    beginAtZero: true
                }

            }

        }

    });


    // Loan Summary Chart
    new Chart(document.getElementById('summaryChart'), {

        type: 'doughnut',

        data: {

            labels: ['Loan Amount', 'Interest Earned'],

            datasets: [{

                data: [
                    {{ $totalLoanAmount }},
                    {{ $totalInterest }}
                ],

                backgroundColor: [
                    '#2563eb',
                    '#f59e0b'
                ]

            }]

        },

        options: {

            responsive: true,

            plugins: {

                legend: {
                    position: 'bottom'
                }

            }

        }

    });

</script>

@endsection