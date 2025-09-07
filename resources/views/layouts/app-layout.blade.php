<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'LibraryMS') }} @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Vite now handles loading all necessary CSS and JS from your external files --}}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @auth
        {{-- This wrapper is the main flex container for the entire authenticated view --}}
        <div id="app-wrapper">
            @include('layouts.partials.sidebar')

            {{-- The content wrapper is a flex child that grows to fill available space --}}
            <div class="content-wrapper">
                @include('layouts.partials.navbar')
                
                {{-- The <main> tag correctly allows content to fill vertical space --}}
                <main class="flex-grow-1">
                    @yield('content')
                </main>
                
                @include('layouts.partials.footer')
            </div>
        </div>
    @else
        {{-- The guest layout is simple and scrollable by default --}}
        @include('layouts.partials.public-navbar')
        <main>
            @yield('content')
        </main>
        @include('layouts.partials.footer')
    @endguest

</body>
</html>