<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduPredict')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .neumorphic { background: #e0e7ff; box-shadow: 8px 8px 16px rgba(0,0,0,0.1), -8px -8px 16px rgba(255,255,255,0.7); border-radius: 12px; }
        .dark .neumorphic { background: #1e293b; box-shadow: 8px 8px 16px rgba(0,0,0,0.3), -8px -8px 16px rgba(255,255,255,0.1);}
        .nav-link { transition: color 0.3s, transform 0.2s; }
        .nav-link:hover { color: #93c5fd; transform: translateY(-2px);}
        .mode-toggle { transition: transform 0.3s; }
        .mode-toggle:hover { transform: rotate(180deg);}
    </style>
    @stack('head')
</head>
<body class="bg-gray-50 font-sans antialiased transition-colors duration-300 flex min-h-screen" data-aos-easing="ease-in-out">
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white flex-shrink-0 min-h-screen hidden md:block">
        <div class="p-6">
            <div class="text-2xl font-bold mb-8">EduPredict</div>
            <nav class="space-y-4">
                <a href="{{ url('/') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Home</a>
                <a href="{{ route('select') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Select Form Level</a>
                <a href="{{ route('form_1_id') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Form One</a>
                <a href="{{ route('form_2_id') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Form Two</a>
                <a href="{{ route('form_3_id') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Form Three</a>
                <a href="{{ route('form_4_id') }}" class="block py-2 px-4 rounded hover:bg-blue-800 transition">Form Four</a>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Header Section -->
        <header class="bg-blue-900 text-white sticky top-0 z-50 neumorphic">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <div class="text-2xl font-bold tracking-tight">Student Predictions</div>
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="nav-link text-white font-medium">Home</a>
                    <a href="{{ route('select') }}" class="nav-link text-white font-medium">Class level</a>
                    <a href="{{ route('form_1_id') }}" class="nav-link text-white font-medium">Form One</a>
                    <a href="{{ route('form_2_id') }}" class="nav-link text-white font-medium">Form Two</a>
                    <a href="{{ route('form_3_id') }}" class="nav-link text-white font-medium">Form Three</a>
                    <a href="{{ route('form_4_id') }}" class="nav-link text-white font-medium">Form Four</a>
                    <a href="https://maktaba.tetea.org/resources/form-1-2/" class="nav-link text-white font-medium">Library</a>
                </nav>
                <div class="flex items-center space-x-4">
                    Change theme  <button id="mode-toggle" class="mode-toggle text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>
                </div>
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white focus:outline-none" onclick="toggleMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-blue-800 neumorphic">
                <nav class="flex flex-col space-y-2 px-4 py-4">
                    <a href="{{ url('/') }}" class="nav-link text-white">Home</a>
                    <a href="{{ route('select') }}" class="nav-link text-white">Class level</a>
                    <a href="{{ route('form_1_id') }}" class="nav-link text-white">Form One</a>
                    <a href="{{ route('form_2_id') }}" class="nav-link text-white">Form Two</a>
                    <a href="{{ route('form_3_id') }}" class="nav-link text-white">Form Three</a>
                    <a href="{{ route('form_4_id') }}" class="nav-link text-white">Form Four</a>
                    <a href="https://maktaba.tetea.org/resources/form-1-2/" class="nav-link text-white">Library</a>
                </nav>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1">
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.2/dist/vanilla-tilt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        const toggleButton = document.getElementById('mode-toggle');
        toggleButton.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
        });
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
        }
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
