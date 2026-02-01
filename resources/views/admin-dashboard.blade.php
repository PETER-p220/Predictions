<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        body.light-mode {
            background: #FFFFFF;
            color: #111827;
        }
        body.dark-mode {
            background: #1F2937;
            color: #F9FAFB;
        }
        .glass-effect {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .light-mode .glass-effect {
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .dark-mode .glass-effect {
            background: rgba(31, 41, 55, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-hidden {
            transform: translateX(-100%);
        }
        .sidebar-visible {
            transform: translateX(0);
        }
        .nav-item {
            position: relative;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .light-mode .nav-item:hover {
            background: rgba(0, 0, 0, 0.03);
        }
        .dark-mode .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .light-mode .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
            border-radius: 10px;
        }
        .dark-mode .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #6B7280;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #4B5563;
        }
        .light-mode .sidebar {
            background: #F7F8FA;
        }
        .dark-mode .sidebar {
            background: #374151;
        }
        .light-mode .active-nav {
            background: rgba(0, 0, 0, 0.06);
            border-left: 4px solid #6B7280;
        }
        .dark-mode .active-nav {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #9CA3AF;
        }
        .button-primary {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .light-mode .button-primary {
            background: #6B7280;
            color: #FFFFFF;
        }
        .dark-mode .button-primary {
            background: #9CA3AF;
            color: #1F2937;
        }
        .light-mode .button-primary:hover {
            background: #4B5563;
        }
        .dark-mode .button-primary:hover {
            background: #D1D5DB;
        }
        .light-mode .text-accent {
            color: #6B7280;
        }
        .dark-mode .text-accent {
            color: #9CA3AF;
        }
        .light-mode .border-accent {
            border-color: #6B7280;
        }
        .dark-mode .border-accent {
            border-color: #9CA3AF;
        }
        .mode-toggle svg {
            transition: transform 0.3s ease;
        }
        .mode-toggle:hover svg {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="min-h-screen light-mode">
    <div class="flex min-h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 sidebar shadow-xl flex-shrink-0 flex flex-col fixed inset-y-0 left-0 z-50 transition-all duration-300 ease-in-out lg:static lg:transform-none">
            <!-- Sidebar Header -->
            <div class="h-20 flex items-center px-6 border-b light-mode:border-gray-100 dark-mode:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="light-mode:text-gray-900 dark-mode:text-gray-100 font-semibold text-lg">EduPanel</h1>
                        <p class="light-mode:text-gray-400 dark-mode:text-gray-400 text-sm">Student Management</p>
                    </div>
                </div>
                <button id="sidebar-toggle" class="lg:hidden light-mode:text-gray-500 dark-mode:text-gray-300 p-2 rounded-lg light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2 custom-scrollbar overflow-y-auto">
                <!-- Upload Results Section -->
                <div class="mb-6">
                    <h3 class="light-mode:text-gray-400 dark-mode:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-3 px-3">Upload Results</h3>
                    <div class="space-y-1">
                        <a href="{{ route('upload') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span>Form One Results</span>
                        </a>
                        <a href="{{ route('upload_2') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span>Form Two Results</span>
                        </a>
                        <a href="{{ route('upload_3') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span>Form Three Results</span>
                        </a>
                        <a href="{{ route('upload_4') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span>Form Four Results</span>
                        </a>
                    </div>
                </div>

                <!-- Students Section -->
                <div class="mb-6">
                    <h3 class="light-mode:text-gray-400 dark-mode:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-3 px-3">Students</h3>
                    <div class="space-y-1">
                        <a href="{{ route('view_form1') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span>Form One Students</span>
                            <div class="ml-auto">
                                <span class="light-mode:bg-gray-100 dark-mode:bg-gray-700 light-mode:text-gray-500 dark-mode:text-gray-300 text-xs px-2 py-1 rounded-full">12</span>
                            </div>
                        </a>
                        <a href="{{ route('view_form2') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span>Form Two Students</span>
                        </a>
                        <a href="{{ route('view_form3') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span>Form Three Students</span>
                        </a>
                        <a href="{{ route('view_form4') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <span>Form Four Students</span>
                        </a>
                    </div>
                </div>

                <!-- Management Section -->
                <div class="mb-6">
                    <h3 class="light-mode:text-gray-400 dark-mode:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-3 px-3">Management</h3>
                    <div class="space-y-1">
                        <a href="{{ route('comments') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                            </div>
                            <span>Comments</span>
                            <div class="ml-auto">
                                <span class="light-mode:bg-gray-100 dark-mode:bg-gray-700 light-mode:text-gray-500 dark-mode:text-gray-300 text-xs px-2 py-1 rounded-full">3</span>
                            </div>
                        </a>

                        <!-- Reports Dropdown -->
                        <div class="relative">
                            <button id="reports-toggle" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium w-full text-left light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300">
                                <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2V9a2 2 0 00-2-2h-2a2 2 0 00-2 2v10"></path>
                                    </svg>
                                </div>
                                <span>Reports</span>
                                <svg id="reports-arrow" class="w-4 h-4 ml-auto transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="reports-menu" class="ml-8 mt-2 space-y-1 max-h-0 overflow-hidden transition-all duration-300">
                                <a href="{{ route('atRisk') }}" class="block px-4 py-2 text-sm light-mode:text-gray-400 dark-mode:text-gray-400 light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition rounded-lg">At Risk Students</a>
                                <a href="{{ route('high_score_students') }}" class="block px-4 py-2 text-sm light-mode:text-gray-400 dark-mode:text-gray-400 light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition rounded-lg">Average Students</a>
                            </div>
                        </div>

                        <a href="{{ route('settings') }}" class="nav-item flex items-center px-4 py-3 rounded-lg light-mode:text-gray-500 dark-mode:text-gray-300 font-medium light-mode:hover:text-gray-900 dark-mode:hover:text-gray-100 transition-all duration-300 @if(Route::currentRouteName() == 'settings') active-nav @endif">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 light-mode:text-gray-500 dark-mode:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37 1 .608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span>Settings</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t light-mode:border-gray-100 dark-mode:border-gray-700">
                <div class="flex items-center space-x-3 p-3 rounded-lg light-mode:bg-gray-100 dark-mode:bg-gray-700">
                    <div class="w-10 h-10 light-mode:bg-gray-100 dark-mode:bg-gray-600 rounded-full flex items-center justify-center">
                        <span class="light-mode:text-gray-500 dark-mode:text-gray-300 font-semibold text-sm">AU</span>
                    </div>
                    <div class="flex-1">
                        <p class="light-mode:text-gray-900 dark-mode:text-gray-100 font-medium text-sm">{{ auth()->user()->name ?? 'Admin User' }}</p>
                        <p class="light-mode:text-gray-400 dark-mode:text-gray-400 text-xs">System Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="glass-effect border-b light-mode:border-gray-100 dark-mode:border-gray-700 px-6 py-4 flex justify-between items-center">
                <div class="flex items-center">
                    <button id="sidebar-open" class="lg:hidden light-mode:text-gray-500 dark-mode:text-gray-300 mr-4 p-2 rounded-lg light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-2xl font-semibold light-mode:text-gray-900 dark-mode:text-gray-100">@yield('title', 'Dashboard Overview')</h1>
                        <p class="light-mode:text-gray-400 dark-mode:text-gray-400 text-sm">Monitor and manage student performance.</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Mode Toggle Button -->
                    <button id="mode-toggle" class="mode-toggle p-2 light-mode:text-gray-500 dark-mode:text-gray-300 rounded-lg light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                        <svg id="mode-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>

                    
                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profile-dropdown" class="flex items-center space-x-2 light-mode:text-gray-500 dark-mode:text-gray-300 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 p-2 rounded-lg transition-all duration-300">
                            <div class="w-8 h-8 light-mode:bg-gray-100 dark-mode:bg-gray-700 rounded-full flex items-center justify-center">
                                <span class="light-mode:text-gray-500 dark-mode:text-gray-300 font-semibold text-sm">{{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}</span>
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="profile-menu" class="absolute right-0 mt-2 w-56 glass-effect rounded-lg shadow-xl hidden z-20 light-mode:border-gray-100 dark-mode:border-gray-700">
                            <div class="p-4 border-b light-mode:border-gray-100 dark-mode:border-gray-700">
                                <p class="light-mode:text-gray-900 dark-mode:text-gray-100 font-semibold">{{ auth()->user()->name ?? 'Admin User' }}</p>
                                <p class="light-mode:text-gray-400 dark-mode:text-gray-400 text-sm">{{ auth()->user()->email ?? 'admin@school.edu' }}</p>
                            </div>
                            <div class="py-2">
                                <a href="#" class="flex items-center px-4 py-2 light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Profile
                                </a>
                                <a href="{{ route('settings') }}" class="flex items-center px-4 py-2 light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37 1 .608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Settings
                                </a>
                                <hr class="light-mode:border-gray-100 dark-mode:border-gray-700 my-2">
                                <form action="{{ route('logout') }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 light-mode:text-gray-400 dark-mode:text-gray-400 light-mode:hover:bg-gray-100 dark-mode:hover:bg-gray-700 transition-all duration-300">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            @yield('content')
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mode toggle functionality
            const modeToggle = document.getElementById('mode-toggle');
            const modeIcon = document.getElementById('mode-icon');
            const body = document.body;

            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme') || 'light-mode';
            body.classList.add(savedTheme);

            if (modeToggle && modeIcon) {
                modeToggle.addEventListener('click', function() {
                    if (body.classList.contains('light-mode')) {
                        body.classList.remove('light-mode');
                        body.classList.add('dark-mode');
                        localStorage.setItem('theme', 'dark-mode');
                        modeIcon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                        `;
                    } else {
                        body.classList.remove('dark-mode');
                        body.classList.add('light-mode');
                        localStorage.setItem('theme', 'light-mode');
                        modeIcon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        `;
                    }
                });
            }

            // Sidebar functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarOpen = document.getElementById('sidebar-open');

            if (sidebar && sidebarToggle && sidebarOpen) {
                function toggleSidebar() {
                    sidebar.classList.toggle('sidebar-hidden');
                    sidebar.classList.toggle('sidebar-visible');
                }

                sidebarToggle.addEventListener('click', toggleSidebar);
                sidebarOpen.addEventListener('click', toggleSidebar);
            }

            // Profile dropdown
            const profileDropdown = document.getElementById('profile-dropdown');
            const profileMenu = document.getElementById('profile-menu');

            if (profileDropdown && profileMenu) {
                profileDropdown.addEventListener('click', function(event) {
                    event.stopPropagation();
                    profileMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', function(e) {
                    if (!profileDropdown.contains(e.target) && !profileMenu.contains(e.target)) {
                        profileMenu.classList.add('hidden');
                    }
                });
            }

            // Reports dropdown
            const reportsToggle = document.getElementById('reports-toggle');
            const reportsMenu = document.getElementById('reports-menu');
            const reportsArrow = document.getElementById('reports-arrow');

            if (reportsToggle && reportsMenu && reportsArrow) {
                reportsToggle.addEventListener('click', function() {
                    const isOpen = reportsMenu.style.maxHeight && reportsMenu.style.maxHeight !== '0px';

                    if (isOpen) {
                        reportsMenu.style.maxHeight = '0px';
                        reportsArrow.style.transform = 'rotate(0deg)';
                    } else {
                        reportsMenu.style.maxHeight = reportsMenu.scrollHeight + 'px';
                        reportsArrow.style.transform = 'rotate(180deg)';
                    }
                });
            }

            // Smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';

            // Fade-in animations for cards
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.card-hover').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>

