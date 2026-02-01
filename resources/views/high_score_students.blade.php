@extends('admin-dashboard')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>High score Students Reports (Forms 1-4)</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        /* Custom styles for enhanced UI/UX */
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(to bottom, #f8fafc, #e2e8f0);
        }
        .gradient-header {
            background: linear-gradient(90deg, #1e40af 0%, #60a5fa 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .card {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e5e7eb;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        .btn-download {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            background: linear-gradient(to right, #f59e0b, #d97706);
        }
        .btn-download:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(234, 179, 8, 0.5);
            background: linear-gradient(to right, #fbbf24, #ea580c);
        }
        .btn-download:focus {
            outline: none;
            ring: 3px solid #1e40af;
        }
        .btn-download::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: 0.5s;
        }
        .btn-download:hover::after {
            left: 100%;
        }
        @media (max-width: 640px) {
            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
            .text-5xl {
                font-size: 2.5rem;
            }
            .card {
                padding: 1.5rem;
            }
        }
        @media (max-width: 768px) {
            .grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="min-h-screen">

<!-- Main Content -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16 max-w-6xl">

    <!-- Header -->
    <header class="mb-16 text-center">
        <h1 class="text-5xl font-extrabold gradient-header mb-4">High score Students Reports</h1>
        <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed">Access comprehensive reports to identify and support high score students across Forms 1 to 4 for improved academic outcomes.</p>
    </header>

    <!-- Reports Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

        <!-- Form 1 At Risk Reports -->
        <section class="card p-8 rounded-3xl" aria-labelledby="form1-title">
            <h2 id="form1-title" class="text-2xl font-bold text-gray-900 mb-4">Form 1 - High score Students</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">Download reports to identify High score students in Form 1 and plan targeted interventions.</p>
            <div>
                <a href="http://127.0.0.1:8000/best_students" class="inline-block px-7 py-3.5 text-white font-semibold rounded-xl btn-download focus:ring-4 focus:ring-blue-500" aria-label="Download Final Exam Prediction for Form 1">Download Final Exam Prediction</a>
            </div>
        </section>

        <!-- Form 2 At Risk Reports -->
        <section class="card p-8 rounded-3xl" aria-labelledby="form2-title">
            <h2 id="form2-title" class="text-2xl font-bold text-gray-900 mb-4">Form 2 - High score Students</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">Download reports to support high score students in Form 2 with tailored academic strategies.</p>
            <div>
                <a href="http://127.0.0.1:8000/best_students_2" class="inline-block px-7 py-3.5 text-white font-semibold rounded-xl btn-download focus:ring-4 focus:ring-blue-500" aria-label="Download Final Exam Prediction for Form 2">Download Final Exam Prediction</a>
            </div>
        </section>

        <!-- Form 3 At Risk Reports -->
        <section class="card p-8 rounded-3xl" aria-labelledby="form3-title">
            <h2 id="form3-title" class="text-2xl font-bold text-gray-900 mb-4">Form 3 - High score Students</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">Download reports to monitor and assist high score students in Form 3 for better performance.</p>
            <div>
                <a href="http://127.0.0.1:8000/best_students_3" class="inline-block px-7 py-3.5 text-white font-semibold rounded-xl btn-download focus:ring-4 focus:ring-blue-500" aria-label="Download Final Exam Prediction for Form 3">Download Final Exam Prediction</a>
            </div>
        </section>

        <!-- Form 4 At Risk Reports -->
        <section class="card p-8 rounded-3xl" aria-labelledby="form4-title">
            <h2 id="form4-title" class="text-2xl font-bold text-gray-900 mb-4">Form 4 - High score Students</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">Download reports to prepare high score students in Form 4 for their final examinations.</p>
            <div>
                <a href="http://127.0.0.1:8000/best_students_4" class="inline-block px-7 py-3.5 text-white font-semibold rounded-xl btn-download focus:ring-4 focus:ring-blue-500" aria-label="Download Final Exam Prediction for Form 4">Download Final Exam Prediction</a>
            </div>
        </section>

    </div>

</div>

</body>
</html>

@endsection
