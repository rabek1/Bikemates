<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'BikeMate') | BikeMate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
  @include('partials.navbar')

  @if(session('ok'))
    <div class="border-b border-line bg-mist"><p class="mx-auto max-w-7xl px-4 py-3 text-sm font-semibold" role="status">{{ session('ok') }}</p></div>
  @endif
  @if(session('err'))
    <div class="border-b border-red-200 bg-red-50"><p class="mx-auto max-w-7xl px-4 py-3 text-sm font-semibold text-red-800" role="alert">{{ session('err') }}</p></div>
  @endif

  <main class="flex-1">
    {{-- Pages that need full-width bands define @section('full'); all others use the centred container. --}}
    @hasSection('full')
      @yield('full')
    @else
      <div class="mx-auto w-full max-w-7xl px-4 py-8">@yield('content')</div>
    @endif
  </main>

  @include('partials.footer')
  @include('partials.floating-actions')
</body>
</html>
