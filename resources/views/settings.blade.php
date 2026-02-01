@extends('admin-dashboard')
@section('title', 'Settings')
@section('content')
<main class="flex-1 overflow-y-auto p-6 custom-scrollbar">
    <div class="w-full max-w-4xl mx-auto">
        <h1 class="text-2xl font-semibold light-mode:text-gray-900 dark-mode:text-gray-100 mb-8">Settings</h1>

        <!-- Add New User Form -->
        <div class="glass-effect rounded-lg p-6 mb-6 light-mode:border-gray-100 dark-mode:border-gray-700 transition duration-300 card-hover">
            <h2 class="text-xl font-semibold light-mode:text-gray-900 dark-mode:text-gray-100 mb-4">Add New User</h2>
            <form action="{{ route('store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="user_name" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Name</label>
                    <input type="text" name="name" id="user_name" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <div>
                    <label for="user_email" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Email</label>
                    <input type="email" name="email" id="user_email" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <div>
                    <label for="user_password" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Password</label>
                    <input type="password" name="password" id="user_password" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <input type="hidden" name="role" value="user">
                <button type="submit" class="w-full button-primary px-4 py-2 rounded-lg font-medium shadow hover:shadow-md transform transition-all duration-300">Add User</button>
            </form>
        </div>

        <!-- Add New Admin Form -->
        <div class="glass-effect rounded-lg p-6 mb-6 light-mode:border-gray-100 dark-mode:border-gray-700 transition duration-300 card-hover">
            <h2 class="text-xl font-semibold light-mode:text-gray-900 dark-mode:text-gray-100 mb-4">Add New Admin</h2>
            <form action="{{ route('store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="admin_name" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Name</label>
                    <input type="text" name="name" id="admin_name" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <div>
                    <label for="admin_email" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Email</label>
                    <input type="email" name="email" id="admin_email" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <div>
                    <label for="admin_password" class="block text-sm font-medium light-mode:text-gray-600 dark-mode:text-gray-400">Password</label>
                    <input type="password" name="password" id="admin_password" required
                        class="mt-1 w-full px-4 py-2 light-mode:bg-gray-50 dark-mode:bg-gray-700 light-mode:border-gray-100 dark-mode:border-gray-600 border rounded-lg light-mode:text-gray-900 dark-mode:text-gray-100 light-mode:placeholder-gray-300 dark-mode:placeholder-gray-400 focus:outline-none focus:ring-2 light-mode:focus:ring-gray-200 dark-mode:focus:ring-gray-600 transition-all duration-300">
                </div>
                <input type="hidden" name="role" value="admin">
                <button type="submit" class="w-full bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-500 font-medium shadow hover:shadow-md transform transition-all duration-300">Add Admin</button>
            </form>
        </div>

       
        <!-- Logout Form -->
        <div class="glass-effect rounded-lg p-6 light-mode:border-gray-100 dark-mode:border-gray-700 transition duration-300 card-hover">
            <h2 class="text-xl font-semibold light-mode:text-gray-900 dark-mode:text-gray-100 mb-4">Logout</h2>
            <form action="{{ route('logout') }}" method="POST" class="space-y-4">
                @csrf
                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 font-medium shadow hover:shadow-md transform transition-all duration-300">Logout</button>
            </form>
        </div>
    </div>
</main>
@endsection

