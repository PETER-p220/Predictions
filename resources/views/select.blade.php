
@extends('homepage')
@section('title', 'Form 1 Students') {{-- or any relevant title --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Form Level | EduPredict</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-card {
            perspective: 1000px;
        }
        .form-card-inner {
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }
        .form-card:hover .form-card-inner {
            transform: rotateY(10deg) scale(1.03);
        }
        .form-level {
            background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);
        }
        .form-level:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #14b8a6 100%);
            box-shadow: 0 20px 25px -5px rgba(20, 184, 166, 0.4);
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 flex items-center justify-center min-h-screen p-4">
    <div class="form-card bg-white p-8 sm:p-12 rounded-3xl shadow-xl w-full max-w-4xl transition-all duration-300 hover:shadow-2xl">
        <!-- Header with back button and title -->
        <div class="flex items-center mb-8">
            <a href="{{ url()->previous() }}" class="text-purple-600 hover:text-teal-500 transition-colors duration-200" aria-label="Go back">
                <i class="fas fa-arrow-left text-xl mr-4"></i>
            </a>
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 tracking-tight">
                Select Your Form Level
            </h1>
        </div>

        <!-- Description -->
        <p class="text-gray-600 mb-10 text-center max-w-2xl mx-auto">
            Choose your current academic level to access personalized performance predictions and learning resources.
        </p>

        <!-- Form selection grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Form 1 -->
            <a href="{{ route('form_1_id') }}" class="form-level group relative flex flex-col items-center justify-center p-6 rounded-2xl text-white transition-all duration-300 h-40">
                <div class="absolute -top-4 -right-4 bg-yellow-400 text-gray-800 rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm shadow-md">
                    1
                </div>
                <i class="fas fa-book-open text-4xl mb-3 group-hover:text-teal-200 transition-colors"></i>
                <h3 class="text-xl font-semibold mb-1">Form One</h3>
                <p class="text-purple-100 text-sm group-hover:text-teal-200 transition-colors">Basic Level</p>
                <div class="absolute bottom-4 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    Click to continue <i class="fas fa-chevron-right ml-1"></i>
                </div>
            </a>

            <!-- Form 2 -->
            <a href="{{ route('form_2_id') }}" class="form-level group relative flex flex-col items-center justify-center p-6 rounded-2xl text-white transition-all duration-300 h-40">
                <div class="absolute -top-4 -right-4 bg-yellow-400 text-gray-800 rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm shadow-md">
                    2
                </div>
                <i class="fas fa-atom text-4xl mb-3 group-hover:text-teal-200 transition-colors"></i>
                <h3 class="text-xl font-semibold mb-1">Form Two</h3>
                <p class="text-purple-100 text-sm group-hover:text-teal-200 transition-colors">Intermediate</p>
                <div class="absolute bottom-4 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    Click to continue <i class="fas fa-chevron-right ml-1"></i>
                </div>
            </a>

            <!-- Form 3 -->
            <a href="{{ route('form_3_id') }}" class="form-level group relative flex flex-col items-center justify-center p-6 rounded-2xl text-white transition-all duration-300 h-40 pulse">
                <div class="absolute -top-4 -right-4 bg-yellow-400 text-gray-800 rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm shadow-md">
                    3
                </div>
                <i class="fas fa-flask text-4xl mb-3 group-hover:text-teal-200 transition-colors"></i>
                <h3 class="text-xl font-semibold mb-1">Form Three</h3>
                <p class="text-purple-100 text-sm group-hover:text-teal-200 transition-colors">Advanced</p>
                <div class="absolute bottom-4 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    Click to continue <i class="fas fa-chevron-right ml-1"></i>
                </div>
            </a>

            <!-- Form 4 -->
            <a href="{{ route('form_4_id') }}" class="form-level group relative flex flex-col items-center justify-center p-6 rounded-2xl text-white transition-all duration-300 h-40">
                <div class="absolute -top-4 -right-4 bg-yellow-400 text-gray-800 rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm shadow-md">
                    4
                </div>
                <i class="fas fa-graduation-cap text-4xl mb-3 group-hover:text-teal-200 transition-colors"></i>
                <h3 class="text-xl font-semibold mb-1">Form Four</h3>
                <p class="text-purple-100 text-sm group-hover:text-teal-200 transition-colors">Final Year</p>
                <div class="absolute bottom-4 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    Click to continue <i class="fas fa-chevron-right ml-1"></i>
                </div>
            </a>
        </div>

        <!-- Help section -->
        <div class="mt-12 bg-blue-50 rounded-xl p-6 border border-blue-100">
            <div class="flex items-start">
                <div class="bg-blue-100 p-3 rounded-full mr-4">
                    <i class="fas fa-question-circle text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Need help selecting?</h3>
                    <p class="text-gray-600 text-sm">
                        Choose the form level you're currently enrolled in. If you're preparing for national exams, select Form Four.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

@endsection
