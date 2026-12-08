@extends('layouts.app')

@section('content')
{{-- Shared all input style --}}
@php
$input = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-200';
@endphp

<div class="mx-auto max-w-xl rounded-xl bg-white p-6 shadow">
  <h2 class="mb-4 text-lg font-bold">Loan Information</h2>

  {{-- Validation errors --}}
  @if ($errors->any())
  <ul class="mb-4 list-inside list-disc rounded-lg bg-red-100 p-3 text-red-800">
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
  @endif

  <form action="{{ route('loans.calculate') }}" method="POST" class="space-y-4">
    @csrf {{-- Required, otherwise you get error 419 --}}

    <!-- Loan Amount -->
    <div>
      <label for="loan_amount" class="mb-1 block font-semibold">Loan Amount ($)</label>
      <input type="number" id="loan_amount" name="loan_amount" step="0.01" min="1"
        value="{{ old('loan_amount') }}" class="{{ $input }}" required>
    </div>

    <!-- Loan Duration and select (Month/Year) -->
    <div>
      <label for="duration" class="mb-1 block font-semibold">Loan Duration</label>
      <div class="flex gap-2">
        <input type="number" id="duration" name="duration" min="1" max="600"
          value="{{ old('duration') }}" class="{{ $input }}" required>
        <select name="duration_type" aria-label="Duration type" class="{{ $input }}">
          <option value="month" @selected(old('duration_type')==='month' )>Month</option>
          <option value="year" @selected(old('duration_type')==='year' )>Year</option>
        </select>
      </div>
    </div>

    <!-- Interest Rate -->
    <div>
      <label for="annual_interest_rate" class="mb-1 block font-semibold">Interest Rate (% per year)</label>
      <input type="number" id="annual_interest_rate" name="annual_interest_rate" step="0.0001"
        min="0" max="100" value="{{ old('annual_interest_rate') }}" class="{{ $input }}" required>
    </div>

    <!-- Start Date -->
    <div>
      <label for="start_date" class="mb-1 block font-semibold">Start Date</label>
      <input type="date" id="start_date" name="start_date"
        value="{{ old('start_date', now()->format('Y-m-d')) }}" class="{{ $input }}" required>
    </div>

    <!-- Button Calculate -->
    <button type="submit" class="w-full cursor-pointer rounded-lg bg-teal-700 py-3 font-semibold text-white hover:bg-teal-800">
      Calculate
    </button>
  </form>
</div>
@endsection