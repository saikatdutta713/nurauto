<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">

    <!-- CSS file -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 px-4">

    <!-- Card -->
    <div class="card shadow-lg rounded-4 p-4 w-100" style="max-width: 420px;">

        <!-- Logo + App Name -->
        <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
            <img src="{{ asset(config('app.logo')) }}" 
                 alt="Logo" 
                 class="rounded-circle shadow border border-light"
                 style="width: 64px; height: 64px; object-fit: contain;">
            <span class="fw-bold fs-4 text-uppercase">
                {{ config('app.name', 'Laravel') }}
            </span>
        </div>

        <!-- Form Slot -->
        <div>
            {{ $slot }}
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous"></script>
</body>

</html>