<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Laravel') }}</title>

  {{-- Precompiled Tailwind CSS served by the package (CSP friendly). Publish the views to use your own build. --}}
  @stack('head')
  <link rel="stylesheet" href="{{ \ikepu_tp\LaravelVersioning\app\Http\Controllers\VersionController::stylesUrl() }}">
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
  <main class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 sm:py-12">
    @yield('content')
  </main>
  @stack('scripts')
</body>

</html>
