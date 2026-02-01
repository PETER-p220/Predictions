@extends('admin-dashboard')

@section('title', 'Upload Form Three Results')

@section('content')
<!-- Main Content -->
<main class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-8 max-w-lg mx-auto border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Upload Form Three Student Results</h1>

        <!-- Success Message -->
        @if (session('message'))
            <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 p-4 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('message') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 p-4 rounded-lg mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Upload Form -->
        <form id="uploadForm" action="{{ route('upload_3') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <label for="results_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Select Results File (CSV, Excel)
                </label>
                <div class="relative">
                    <input type="file" id="results_file" name="results_file" accept=".csv,.xlsx,.xls" required
                           class="block w-full text-sm text-gray-500 dark:text-gray-400
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-indigo-50 file:text-indigo-700
                                  hover:file:bg-indigo-100
                                  dark:file:bg-indigo-900 dark:file:text-indigo-300
                                  dark:hover:file:bg-indigo-800
                                  cursor-pointer">
                </div>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Supported formats: CSV, Excel (.xlsx, .xls). Max size: 10MB.</p>
            </div>
            <button type="submit" id="submitButton"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-colors duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span id="buttonText">Upload Results</span>
                <svg class="w-5 h-5 ml-2 hidden" id="spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 0116 0"></path>
                </svg>
            </button>
        </form>
    </div>
</main>

<script>
    document.getElementById('uploadForm').addEventListener('submit', function(e) {
        const submitButton = document.getElementById('submitButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('spinner');

        submitButton.disabled = true;
        buttonText.textContent = 'Uploading...';
        spinner.classList.remove('hidden');
    });
</script>
@endsection
