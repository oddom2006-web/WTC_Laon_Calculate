<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Loan Calculator')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 print:bg-white print:text-sm">
  
  <header class="border-b border-slate-200 print:hidden bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-4">
      <span class="text-lg font-bold text-teal-700">💰 Loan Calculator</span>

      <nav class="flex gap-1">
        @foreach (['loans.index' => 'Calculate', 'loans.history' => 'History', 'dashboard' => 'Dashboard'] as $name => $label)
        <a href="{{ route($name) }}"
          class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($name) ? 'bg-teal-700 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
          {{ $label }}
        </a>
        @endforeach
      </nav>
    </div>
  </header>

  <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 print:max-w-none print:p-0">
    @yield('content')
  </main>

  {{-- Change this text to your team name and subject --}}
  <footer class="border-t border-slate-200 py-4 text-center text-sm text-slate-500 print:hidden">
   · Loan Calculator · {{ date('Y') }}
  </footer>
</body>

</html>