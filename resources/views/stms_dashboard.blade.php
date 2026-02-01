<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SchoolSync - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md border-r border-gray-200 flex flex-col">
            <div class="h-16 flex items-center justify-center bg-gradient-to-r from-red-600 to-orange-500 shadow text-white font-bold text-lg">
                Admin Panel
            </div>
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
                <a href="{{ route('upload') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">📄 <span class="ml-3">Form One Results</span></a>
                <a href="{{ route('upload_2') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">📄 <span class="ml-3">Form Two Results</span></a>
                <a href="{{ route('upload_3') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">📄 <span class="ml-3">Form Three Results</span></a>
                <a href="{{ route('upload_4') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">📄 <span class="ml-3">Form Four Results</span></a>
                <a href="{{ route('comments') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">💬 <span class="ml-3">Comments</span></a>
                <a href="{{ route('settings') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">⚙️ <span class="ml-3">Settings</span></a>
                <a href="{{ route('reports') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">📊 <span class="ml-3">Reports</span></a>
                <a href="{{ route('STMS') }}" class="flex items-center px-4 py-3 rounded-md hover:bg-red-100">🏫 <span class="ml-3">School Management</span></a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Top Navigation -->
            <header class="bg-blue-600 text-white p-4 shadow-md">
                <div class="flex flex-col sm:flex-row justify-between items-center">
                    <h1 class="text-2xl font-bold">SchoolSync</h1>
                    <div class="flex space-x-4 mt-2 sm:mt-0">
                        <a href="{{ route('admin-dashboard') }}" class="hover:underline">Dashboard</a>
                        <a href="{{ route('predictions') }}" class="hover:underline">Predictions</a>
                        <a href="" class="hover:underline">Interventions</a>
                        <a href="{{ route('reports') }}" class="hover:underline">Reports</a>
                        <a href="{{ route('settings') }}" class="hover:underline">Settings</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:underline">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-blue-600 text-white p-4 text-center">
                <p>© 2025 SchoolSync. All rights reserved.</p>
                <div class="mt-2 space-x-4">
                    <a href="" class="hover:underline">Privacy Policy</a>
                    <a href="" class="hover:underline">Terms of Service</a>
                    <a href="" class="hover:underline">Support</a>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>



