@extends('homepage')
@section('title', 'Form 4 Students') {{-- or any relevant title --}}
@section('content')
<section class="min-h-screen bg-gradient-to-br from-green-50 to-emerald-100 dark:from-gray-900 dark:to-gray-800 flex items-center justify-center p-4">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Main Card Container -->
    <div class="w-full max-w-md bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm rounded-3xl overflow-hidden shadow-2xl shadow-emerald-200/50 dark:shadow-gray-900/30 border border-white/20 dark:border-gray-700/50 transition-all duration-500 hover:shadow-emerald-300/70 dark:hover:shadow-gray-800/50">
        <!-- Decorative Header Strip -->
        <div class="h-2 bg-gradient-to-r from-emerald-400 to-teal-500"></div>

        <!-- Content Area -->
        <div class="p-8 space-y-6">
            <!-- Logo and Title -->
            <div class="text-center space-y-3">
                <div class="inline-flex items-center justify-center p-3 rounded-full bg-emerald-100/80 dark:bg-gray-800 shadow-inner border border-emerald-200/50 dark:border-gray-700">
                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    Academic Insights
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                    Unlock your personalized performance prediction
                </p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="animate-fade-in bg-emerald-50 dark:bg-gray-800 border border-emerald-200 dark:border-emerald-800/50 rounded-xl p-4 flex items-start">
                    <svg class="flex-shrink-0 w-5 h-5 text-emerald-600 dark:text-emerald-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-emerald-800 dark:text-emerald-200">Ready to view</h3>
                        <p class="text-sm text-emerald-700 dark:text-emerald-300 mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('form_4_id') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Input Field -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="candidate_no">
                        Your Candidate ID
                    </label>
                    <div class="relative">
                        <input
                            id="candidate_no"
                            name="candidate_no"
                            type="text"
                            required
                            placeholder="C12345678"
                            class="block w-full px-4 py-3 pl-11 text-sm bg-white/50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-all duration-200 dark:text-white placeholder-gray-400 dark:placeholder-gray-500"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Enter the ID provided by your institution
                    </p>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full flex justify-center items-center px-6 py-3.5 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-md transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-emerald-400/30 dark:focus:ring-emerald-600/30 transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                    Generate My Report
                </button>
            </form>

            <!-- Footer Note -->
            <div class="pt-4 border-t border-gray-100 dark:border-gray-800/50 text-center">
                <p class="text-xs text-gray-400 dark:text-gray-500 inline-flex items-center">
                    <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Protected by end-to-end encryption
                </p>
            </div>
        </div>
    </div>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</section>
@endsection

