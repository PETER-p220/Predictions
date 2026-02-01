<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduPredict')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen flex">

    <!-- Sidebar Navigation -->
    <aside class="w-64 bg-white shadow-xl z-40 sidebar-transition flex-shrink-0 min-h-screen hidden md:block">
        <div class="p-6 border-b border-gray-200 flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Student Predictions</h2>
        </div>
        <nav class="p-4 space-y-2">
            <a href="{{ url('/') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition group">
                <i class="fas fa-home w-5"></i>
                <span class="font-medium">Home</span>
            </a>
            <a href="{{ route('select') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition group">
                <i class="fas fa-layer-group w-5"></i>
                <span class="font-medium">Select Class Level</span>
            </a>
            <div class="pt-4 pb-2">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3">Student Forms</h3>
            </div>
            <a href="{{ route('form_1_id') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-green-50 hover:text-green-600 transition group">
                <div class="w-5 h-5 bg-green-100 text-green-600 rounded flex items-center justify-center text-xs font-bold">1</div>
                <span class="font-medium">Form 1 Students</span>
            </a>
            <a href="{{ route('form_2_id') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition group">
                <div class="w-5 h-5 bg-blue-100 text-blue-600 rounded flex items-center justify-center text-xs font-bold">2</div>
                <span class="font-medium">Form 2 Students</span>
            </a>
            <a href="{{ route('form_3_id') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 transition group">
                <div class="w-5 h-5 bg-yellow-100 text-yellow-600 rounded flex items-center justify-center text-xs font-bold">3</div>
                <span class="font-medium">Form 3 Students</span>
            </a>
            <a href="{{ route('form_4_id') }}" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50 hover:text-red-600 transition group">
                <div class="w-5 h-5 bg-red-100 text-red-600 rounded flex items-center justify-center text-xs font-bold">4</div>
                <span class="font-medium">Form 4 Students</span>
            </a>
            <div class="pt-6">
                <a href="#" class="nav-item flex items-center space-x-3 p-3 rounded-lg hover:bg-purple-50 hover:text-purple-600 transition group">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span class="font-medium">Advanced Analytics</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Top Navbar -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button class="md:hidden text-blue-600 focus:outline-none" onclick="document.getElementById('sidebar').classList.toggle('hidden')">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <span class="text-lg font-bold text-blue-700">EduPredict</span>
                </div>
                <div>
                    <span class="text-gray-500 text-sm">Academic Performance Analysis</span>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 md:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
