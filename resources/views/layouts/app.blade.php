<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - HR Management</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen text-[#1F2937] antialiased">
    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-indigo-950/25 backdrop-blur-[2px] lg:hidden"></div>

        <!-- Left Sidebar -->
        @include('components.sidebar')

        <!-- Main Content Area -->
        <div class="flex min-w-0 flex-1 flex-col">
            @include('components.navbar')

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl space-y-6">
                    @include('components.alert')
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-[#E2E8F0] bg-[#FCFDFF] px-4 py-4 text-center text-xs text-[#64748B] sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} HR Management &mdash; Employee Management System
            </footer>
        </div>
    </div>

    @include('components.delete-modal')
    @stack('scripts')
</body>

</html>