@extends('layouts.app')

@section('title', 'Loan Result')

@section('content')
<div class="mb-5 rounded-xl bg-white p-6 shadow print:p-0 print:shadow-none">
  <h2 class="mb-2 text-lg font-bold">Summary</h2>
  <p class="mb-4 text-slate-600">
    Loan: ${{ number_format((float) $loan->loan_amount, 2) }} |
    {{ $loan->duration_months }} months |
    {{ (float) $loan->annual_interest_rate }}% per year |
    Start: {{ $loan->start_date->format('d/m/Y') }}
  </p>

  {{-- Three summary boxes, kept side by side on paper --}}
  <div class="grid gap-3 sm:grid-cols-3 print:grid-cols-3">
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

<div class="mb-5 rounded-xl bg-white p-6 shadow print:p-0 print:shadow-none">
  <h2 class="mb-4 text-lg font-bold">Payment Schedule</h2>

  <div class="overflow-x-auto print:overflow-visible">
    <table class="w-full whitespace-nowrap text-left">
      <thead class="bg-slate-50">
        <tr class="[&>th]:px-3 [&>th]:py-2">
          <th>No.</th>
          <th>Payment Date</th>
          <th>Total per Month</th>
          <th>Principal</th>
          <th>Interest</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200">
        @foreach ($schedule as $row)
        <tr class="break-inside-avoid hover:bg-slate-50 [&>td]:px-3 [&>td]:py-2">
          <td>{{ $row['month'] }}</td>
          <td>{{ \Carbon\Carbon::parse($row['payment_date'])->format('d/m/Y') }}</td>
          <td>${{ number_format($row['payment'], 2) }}</td>
          <td>${{ number_format($row['principal'], 2) }}</td>
          <td>${{ number_format($row['interest'], 2) }}</td>
          <td>${{ number_format($row['balance'], 2) }}</td>
        </tr>
        @endforeach
      </tbody>

      {{-- print:table-row-group stops the total from repeating on every page --}}
      <tfoot class="border-t-2 border-teal-700 bg-teal-50 font-bold print:table-row-group">
        <tr class="[&>td]:px-3 [&>td]:py-3">
          <td colspan="2">Total</td>
          <td>${{ number_format(collect($schedule)->sum('payment'), 2) }}</td>
          <td>${{ number_format(collect($schedule)->sum('principal'), 2) }}</td>
          <td>${{ number_format(collect($schedule)->sum('interest'), 2) }}</td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

{{-- Buttons are hidden when printing --}}
<div class="flex gap-3 print:hidden">
  <a href="{{ route('loans.index') }}" class="rounded-lg bg-teal-700 px-5 py-2.5 text-white hover:bg-teal-800">
    Calculate Again
  </a>
  <button type="button" onclick="window.print()" class="cursor-pointer rounded-lg border border-teal-700 px-5 py-2.5 text-teal-700 hover:bg-teal-50">
    Print / Save PDF
  </button>
</div>
@endsection