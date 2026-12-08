@extends('layouts.app')

@section('title', 'Loan Result')

@section('content')
<div class="mb-5 rounded-xl bg-white p-6 shadow">
  <h2 class="mb-2 text-lg font-bold">Summary</h2>
  <p class="mb-4 text-slate-600">
    Loan: ${{ number_format((float) $loan->loan_amount, 2) }} |
           {{ $loan->duration_months }} months |
           {{ (float) $loan->annual_interest_rate }}% per year |
    Start: {{ $loan->start_date->format('d/m/Y') }}
  </p>

  {{-- Three summary boxes --}}
  <div class="grid gap-3 sm:grid-cols-3">
    <div class="rounded-lg bg-teal-50 p-4">
      Monthly Payment (EMI)
      <strong class="block text-2xl text-teal-700">${{ number_format((float) $loan->monthly_emi, 2) }}</strong>
    </div>
    <div class="rounded-lg bg-teal-50 p-4">
      Total Money to Pay
      <strong class="block text-2xl text-teal-700">${{ number_format((float) $loan->total_payment, 2) }}</strong>
    </div>
    <div class="rounded-lg bg-teal-50 p-4">
      Total Money to Earn
      <strong class="block text-2xl text-teal-700">${{ number_format((float) $loan->total_interest, 2) }}</strong>
    </div>
  </div>
</div>

<div class="mb-5 rounded-xl bg-white p-6 shadow">
  <h2 class="mb-4 text-lg font-bold">Payment Schedule</h2>

  {{-- Scrolls sideways on small screens --}}
  <div class="overflow-x-auto">
    <table class="w-full whitespace-nowrap text-left">
      <thead class="bg-slate-50">
        <tr class="[&>th]:px-3 [&>th]:py-2">
          <th class="text-left">No.</th>
          <th class="text-left">Payment Date</th>
          <th>Total per Month</th>
          <th>Principal</th>
          <th>Interest</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200">
        @foreach ($schedule as $row)
        <tr class="hover:bg-slate-50 [&>td]:px-3 [&>td]:py-2">
          <td class="text-left">{{ $row['month'] }}</td>
          <td class="text-left">{{ \Carbon\Carbon::parse($row['payment_date'])->format('d/m/Y') }}</td>
          <td>${{ number_format($row['payment'], 2) }}</td>
          <td>${{ number_format($row['principal'], 2) }}</td>
          <td>${{ number_format($row['interest'], 2) }}</td>
          <td>${{ number_format($row['balance'], 2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<a href="{{ route('loans.index') }}" class="inline-block rounded-lg bg-teal-700 px-5 py-2.5 text-white hover:bg-teal-800">
  Calculate Again
</a>
@endsection