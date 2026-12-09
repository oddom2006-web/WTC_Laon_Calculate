@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="title">Dashboard</h1>

@if ($totalLoans === 0)
{{-- Shown when there is no data yet --}}
<div class="card text-center">
  <p class="mb-4 text-slate-500">No loans yet.</p>
  <a href="{{ route('loans.index') }}" class="btn">Calculate your first loan</a>
</div>
@else
{{-- Statistic cards --}}
<div class="mb-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @foreach ([
  '📄 Total Loans' => number_format($totalLoans),
  '💵 Total Lent' => '$' . number_format($totalLent, 2),
  '📈 Expected Interest' => '$' . number_format($totalInterest, 2),
  '🗓️ Average EMI' => '$' . number_format($averageEmi, 2),
  ] as $label => $value)
  <div class="card">
    <p class="text-sm text-slate-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-bold text-teal-700">{{ $value }}</p>
  </div>
  @endforeach
</div>

{{-- Vertical bar chart drawn with SVG --}}
<div class="card mb-5">
  <h2 class="mb-4 font-bold">Amount Lent (Last 6 Months)</h2>
  <svg viewBox="0 0 600 220" class="w-full">
    @foreach ($chart as $item)
    @php
    // Each month gets a 100px wide slot, tallest bar is 150px
    $amount = $item['total'];
    $month = $item['label'];
    $height = $amount / $maxTotal * 150;
    $x = $loop->index * 100 + 50;
    $barX = $x - 25;
    $barY = 190 - $height;
    $textY = $barY - 8;
    @endphp

    <rect x="{{ $barX }}" y="{{ $barY }}" width="50" height="{{ $height }}" rx="4" class="fill-teal-600" />
    <text x="{{ $x }}" y="{{ $textY }}" text-anchor="middle" class="fill-slate-700 text-xs">${{ number_format($amount) }}</text>
    <text x="{{ $x }}" y="210" text-anchor="middle" class="fill-slate-500 text-xs">{{ $month }}</text>
    @endforeach
  </svg>
</div>

{{-- Principal compared with interest --}}
<div class="card mb-5">
  <h2 class="mb-3 font-bold">Principal vs Interest</h2>
  <progress value="{{ $totalLent }}" max="{{ $totalLent + $totalInterest }}"
    class="h-5 w-full appearance-none overflow-hidden rounded bg-amber-400 [&::-webkit-progress-bar]:bg-amber-400 [&::-webkit-progress-value]:bg-teal-600 [&::-moz-progress-bar]:bg-teal-600"></progress>
  <div class="mt-2 flex justify-between text-sm">
    <span class="text-teal-700">■ Principal: ${{ number_format($totalLent, 2) }}</span>
    <span class="text-amber-600">■ Interest: ${{ number_format($totalInterest, 2) }}</span>
  </div>
</div>

{{-- Five newest loans --}}
<div class="card">
  <h2 class="mb-3 font-bold">Recent Loans</h2>
  <ul class="divide-y divide-slate-100">
    @foreach ($recent as $loan)
    <li class="flex justify-between py-2">
      <span>${{ number_format((float) $loan->loan_amount, 2) }} · {{ $loan->duration_months }} months</span>
      <a href="{{ route('loans.show', $loan) }}" class="text-teal-700 hover:underline">View</a>
    </li>
    @endforeach
  </ul>
</div>
@endif
@endsection