@extends('layouts.app')

@section('title', 'Loan Calculation Result')

@section('content')

<!-- Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="section-title">
            <i class="bi bi-clipboard-data text-primary"></i>
            Loan Calculation Result
        </h2>

        <p class="text-muted">
            Your loan repayment summary and schedule.
        </p>
    </div>

    <a href="{{ route('loans.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i>
        New Calculation
    </a>

</div>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Loan Calculation Result</h3>

    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print / Save PDF
        </button>

        <a href="{{ route('loans.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-3">

            <div class="text-muted">
                Loan Amount
            </div>

            <h3 class="fw-bold mt-2">
                ${{ number_format($loan->loan_amount, 2) }}
            </h3>

        </div>
    </div>


    <div class="col-md-4">
        <div class="card p-3">

            <div class="text-muted">
                Monthly EMI
            </div>

            <h3 class="fw-bold text-primary mt-2">
                ${{ number_format($loan->monthly_emi, 2) }}
            </h3>

        </div>
    </div>


    <div class="col-md-4">
        <div class="card p-3">

            <div class="text-muted">
                Total Interest
            </div>

            <h3 class="fw-bold text-danger mt-2">
                ${{ number_format($loan->total_interest, 2) }}
            </h3>

        </div>
    </div>

</div>


<!-- Loan Information -->
<div class="card p-4 mb-4">

    <h5 class="section-title mb-3">
        Loan Information
    </h5>

    <div class="row">

        <div class="col-md-6 mb-3">
            <small class="text-muted">Duration</small>

            <div class="fw-bold">
                {{ $loan->duration }} {{ ucfirst($loan->duration_type) }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Annual Interest Rate</small>

            <div class="fw-bold">
                {{ $loan->annual_interest_rate }}%
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Start Date</small>

            <div class="fw-bold">
                {{ $loan->start_date->format('d M Y') }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Total Payment</small>

            <div class="fw-bold text-success">
                ${{ number_format($loan->total_payment, 2) }}
            </div>
        </div>

    </div>

</div>


<!-- Payment Schedule -->
<div class="card p-4">

    <h5 class="section-title mb-3">
        Monthly Payment Schedule
    </h5>

    <div class="table-responsive">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-light">

                <tr>
                    <th>No.</th>
                    <th>Payment Date</th>
                    <th>Monthly Payment</th>
                    <th>Principal</th>
                    <th>Interest</th>
                    <th>Remaining Balance</th>
                </tr>

            </thead>

            <tbody>

                @foreach($schedule as $row)

                    <tr>

                        <td>{{ $row['month'] }}</td>

                        <td>{{ $row['payment_date'] }}</td>

                        <td class="fw-bold">
                            ${{ number_format($row['payment'], 2) }}
                        </td>

                        <td class="text-success">
                            ${{ number_format($row['principal'], 2) }}
                        </td>

                        <td class="text-danger">
                            ${{ number_format($row['interest'], 2) }}
                        </td>

                        <td>
                            ${{ number_format($row['balance'], 2) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<style>
    @media print {

        /* Hide buttons and navigation */
        .no-print,
        nav,
        header,
        footer {
            display: none !important;
        }

        /* Remove background colors */
        body {
            background: white !important;
            color: black !important;
        }

        /* Make content fit the page */
        .container,
        .main-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Avoid breaking table rows */
        tr {
            page-break-inside: avoid;
        }

        /* Better print layout */
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        @page {
            size: A4;
            margin: 15mm;
        }
    }
</style>

@endsection