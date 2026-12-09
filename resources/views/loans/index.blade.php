@extends('layouts.app')

@section('content')
<div class="card mx-auto max-w-2xl">
  <h1 class="title">Loan Information</h1>

  {{-- Validation errors --}}
  @if ($errors->any())
    <ul class="mb-4 list-inside list-disc rounded-lg bg-red-100 p-3 text-red-800">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form action="{{ route('loans.calculate') }}" method="POST" class="grid gap-4 sm:grid-cols-2">
    @csrf

    <label class="block font-semibold">Loan Amount
      <span class="relative mt-1 block font-normal">
        <span class="absolute left-3 top-2.5 text-slate-400">$</span>
        <input type="number" name="loan_amount" step="0.01" min="1" placeholder="1000"
          value="{{ old('loan_amount') }}" class="field pl-8" required>
      </span>
    </label>

    <label class="block font-semibold">Interest Rate (per year)
      <span class="relative mt-1 block font-normal">
        <input type="number" name="annual_interest_rate" step="0.0001" min="0" max="100" placeholder="12"
          value="{{ old('annual_interest_rate') }}" class="field pr-14" required>
        <span class="absolute right-9 top-2.5 text-slate-400">%</span>
      </span>
    </label>

    <label class="block font-semibold">Duration
      <input type="number" name="duration" min="1" max="600" placeholder="12"
        value="{{ old('duration') }}" class="field mt-1 font-normal" required>
    </label>

    <label class="block font-semibold">Duration Type
      <select name="duration_type" class="field mt-1 font-normal">
        <option value="month" @selected(old('duration_type') === 'month')>Month</option>
        <option value="year" @selected(old('duration_type') === 'year')>Year</option>
      </select>
    </label>

    <label class="block font-semibold sm:col-span-2">Start Date
      <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}"
        class="field mt-1 font-normal" required>
    </label>

    <button type="submit" class="btn sm:col-span-2">Calculate</button>
  </form>
</div>
@endsection