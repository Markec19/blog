<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Blog'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    @include('partials.nav')

    @hasSection('header')
      <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4">
          @yield('header')
        </div>
      </header>
    @endif

    <main class="py-6">
      <div class="max-w-7xl mx-auto px-4">
        @yield('content')
      </div>
    </main>
</body>
</html>
