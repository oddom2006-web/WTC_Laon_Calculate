@extends('layouts.app')

@section('title', 'Loan Calculator')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <!-- Page Heading -->
        <div class="mb-4">
            <h2 class="section-title">
                <i class="bi bi-calculator-fill text-primary"></i>
                Loan Calculator
            </h2>

            <p class="text-muted">
                Enter your loan information to calculate monthly payments.
            </p>
        </div>

        <!-- Calculator Form -->
        <div class="card p-4">

            <form action="{{ route('loans.calculate') }}" method="POST">

                @csrf

                <div class="row">

                    <!-- Loan Amount -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Loan Amount ($)
                        </label>

                        <input
                            type="number"
                            name="loan_amount"
                            class="form-control"
                            placeholder="Enter loan amount"
                            min="0.01"
                            step="0.01"
                            value="{{ old('loan_amount') }}"
                            required
                        >

                        @error('loan_amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Duration -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Loan Duration
                        </label>

                        <input
                            type="number"
                            name="duration"
                            class="form-control"
                            placeholder="Enter duration"
                            min="1"
                            max="600"
                            value="{{ old('duration') }}"
                            required
                        >

                        @error('duration')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Duration Type -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Duration Type
                        </label>

                        <select name="duration_type" class="form-select" required>

                            <option value="">Select Duration</option>

                            <option value="year"
                                {{ old('duration_type') == 'year' ? 'selected' : '' }}>
                                Year
                            </option>

                            <option value="month"
                                {{ old('duration_type') == 'month' ? 'selected' : '' }}>
                                Month
                            </option>

                        </select>

                        @error('duration_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Interest Rate -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Annual Interest Rate (%)
                        </label>

                        <input
                            type="number"
                            name="annual_interest_rate"
                            class="form-control"
                            placeholder="Example: 12"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('annual_interest_rate') }}"
                            required
                        >

                        @error('annual_interest_rate')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Start Date -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Loan Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ old('start_date') }}"
                            required
                        >

                        @error('start_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 mt-3">

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-calculator"></i>
                        Calculate Loan
                    </button>

                    <button type="reset" class="btn btn-outline-secondary px-4">
                        Reset
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection