<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Loan Calculator')</title>

  <!-- Load Tailwind CSS and JS through Vite -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-900">
  <header class="bg-teal-700 py-5 text-center text-xl font-bold text-white">
    Loan Calculator (EMI)
  </header>

  <main class="mx-auto max-w-4xl px-4 py-8">
    <!-- Each page puts its content here -->
    @yield('content')
  </main>
</body>

</html>