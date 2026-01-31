<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jamu Madura Storefront')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Playfair+Display:wght@400;600;700&family=Noto+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-text-main dark:text-[#f3eae8] antialiased">
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <!-- Header -->
        @include('partials.header')
        
        <!-- Main Content -->
        <main class="flex-1 w-full max-w-[1440px] mx-auto flex flex-col">
            @yield('content')
        </main>
        
        <!-- Footer -->
        @include('partials.footer')
        
        <!-- Chatbot -->
        @if(View::hasSection('chatbot') || config('app.show_chatbot', true))
            @include('partials.chatbot')
        @endif
    </div>
    
    @stack('scripts')
</body>
</html>
