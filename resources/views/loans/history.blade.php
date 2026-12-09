@extends('layouts.app')

@section('title', 'Loan History')

@section('content')
<h1 class="title">Loan History</h1>

<div class="card">
  <div class="overflow-x-auto">
    <table class="table">
      <thead>
        <tr>
          <th>Created</th>
          <th class="num">Amount</th>
          <th class="num">Months</th>
          <th class="num">Rate</th>
          <th class="num">EMI</th>
          <th class="num">Total to Pay</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($loans as $loan)
        <tr>
          <td>{{ $loan->created_at->format('d/m/Y') }}</td>
          <td class="num">${{ number_format((float) $loan->loan_amount, 2) }}</td>
          <td class="num">{{ $loan->duration_months }}</td>
          <td class="num">{{ (float) $loan->annual_interest_rate }}%</td>
          <td class="num">${{ number_format((float) $loan->monthly_emi, 2) }}</td>
          <td class="num">${{ number_format((float) $loan->total_payment, 2) }}</td>
          <td><a href="{{ route('loans.show', $loan) }}" class="text-teal-700 underline">View</a></td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-slate-500">No loans yet.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $loans->links() }}</div>
</div>
@endsection