<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-100">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="">
    <meta name="keywords" content="">
    <title>
        @hasSection('title')
            @yield('title') | {{ config('app.name') }}
        @else
            @php
                $routeName = Route::currentRouteName();
                $routeTitle = match ($routeName) {
                    'home' => 'Home',
                    'user' => 'User',
                    'rolesandpermissions' => 'Roles & Permissions',
                    default => config('app.name'),
                };
            @endphp
            {{ $routeTitle }} | {{ config('app.name') }}
        @endif
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-100">
    @include('partials.sidenav')

    <main class="ml-64 min-h-screen bg-gray-100 p-6">
        @yield('content')
    </main>

</body>

</html>
