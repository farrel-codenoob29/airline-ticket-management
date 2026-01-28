<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .transition-all {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="flex min-h-screen">
        <!-- Sidebar (Only for Admin) -->
        @if (auth()->check() && auth()->user()->hasRole('admin'))
            @include('layouts.sidebar')
        @endif

        <!-- Main Content Wrapper -->
        <div
            class="flex-1 flex flex-col min-w-0 {{ auth()->check() && auth()->user()->hasRole('admin') ? 'overflow-hidden' : '' }}">

            <!-- Mobile Header (Visible on small screens) -->
            <div class="md:hidden flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-1.5 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800">TIKETPESAWAT</span>
                </div>
                <!-- Responsive Nav Trigger would go here if we implemented full mobile sidebar -->
                @include('layouts.navigation')
            </div>

            <!-- Top Navbar for User (Non-Admin) or Desktop Header -->
            @if (!auth()->check() || !auth()->user()->hasRole('admin'))
                @include('layouts.navigation')
            @endif


            <!-- Alert Container -->
            <div id="alert-container" class="container mx-auto px-6 mt-6">
                @if (session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative shadow-sm mb-4 flex items-center gap-3 animate-fade-in-down"
                        role="alert">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <strong class="font-bold">Sukses!</strong>
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3" style="cursor:pointer"
                            onclick="this.parentElement.style.display='none';">
                            <svg class="fill-current h-6 w-6 text-emerald-500" role="button"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <title>Close</title>
                                <path
                                    d="M14.348 5.652a1 1 0 00-1.414 0L10 8.586 7.066 5.652a1 1 0 00-1.414 1.414L8.586 10l-2.934 2.934a1 1 0 101.414 1.414L10 11.414l2.934 2.934a1 1 0 001.414-1.414L11.414 10l2.934-2.934a1 1 0 000-1.414z" />
                            </svg>
                        </span>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main
                class="flex-1 {{ auth()->check() && auth()->user()->hasRole('admin') ? 'overflow-x-hidden overflow-y-auto' : '' }} bg-gray-50">
                <!-- Page Heading (Optional) -->
                @if (isset($header))
                    <header class="bg-white shadow-sm border-b border-gray-100">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>
