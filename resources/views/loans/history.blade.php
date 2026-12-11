@extends('layouts.app')

@section('title', 'Loan History')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="section-title">
            <i class="bi bi-clock-history text-primary"></i>
            Loan History
        </h2>

        <p class="text-muted">
            View and manage previously calculated loans
        </p>
    </div>

    <a href="{{ route('loans.index') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        New Loan
    </a>

</div>


{{-- Success Message --}}
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif


{{-- Loan History Table --}}
<div class="card p-4">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>ID</th>
                    <th>Loan Amount</th>
                    <th>Duration</th>
                    <th>Interest Rate</th>
                    <th>Monthly EMI</th>
                    <th>Total Payment</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                @forelse($loans as $loan)

                    <tr>

                        <td>#{{ $loan->id }}</td>

                        <td class="fw-bold">
                            ${{ number_format($loan->loan_amount, 2) }}
                        </td>

                        <td>
                            {{ $loan->duration }}
                            {{ ucfirst($loan->duration_type) }}
                        </td>

                        <td>
                            {{ number_format((float) $loan->annual_interest_rate, 2) }}%
                        </td>

                        <td class="text-primary fw-bold">
                            ${{ number_format($loan->monthly_emi, 2) }}
                        </td>

                        <td class="text-success fw-bold">
                            ${{ number_format($loan->total_payment, 2) }}
                        </td>

                        <td>
                            {{ $loan->created_at->format('d M Y') }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                {{-- View Button --}}
                                <a href="{{ route('loans.show', $loan->id) }}"
                                   class="btn btn-sm btn-outline-primary">

                                    <i class="bi bi-eye"></i>

                                </a>


                                {{-- Delete Button --}}
                                <form action="{{ route('loans.destroy', $loan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this loan?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center text-muted py-4">

                            <i class="bi bi-inbox fs-2"></i>

                            <p class="mb-0 mt-2">
                                No loan records found.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}
    <div class="mt-3">

        {{ $loans->links() }}

    </div>

</div>

@endsection