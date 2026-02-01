@extends('homepage')
@section('title', 'Student Profile')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.2.7/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Student Profile</h1>
                <a href="{{ url('homepage') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    ← Back to Home
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-8">
        @if(!$student)
            <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                <div class="text-red-600 text-4xl mb-4">⚠️</div>
                <h2 class="text-xl font-semibold text-red-800 mb-2">No Student Data Available</h2>
                <p class="text-red-600">Please check the student ID and try again.</p>
            </div>
        @else
            <!-- Student Info Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="text-sm text-gray-600 mb-1">Candidate Number</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $student->candidate_no ?? 'N/A' }}</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="text-sm text-gray-600 mb-1">Gender</div>
                    <div class="text-2xl font-bold text-gray-900">
                        {{ $student->sex == 'M' ? 'Male' : ($student->sex == 'F' ? 'Female' : 'N/A') }}
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="text-sm text-gray-600 mb-1">Average Score</div>
                    <div class="text-2xl font-bold
                        @if(($student->average ?? 0) >= 70) text-green-600
                        @elseif(($student->average ?? 0) >= 50) text-yellow-600
                        @else text-red-600
                        @endif">
                        {{ number_format($student->average ?? 0, 1) }}%
                    </div>
                </div>
            </div>

            <!-- Subject Scores -->
            <div class="bg-white rounded-lg shadow-sm border mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Subject Performance</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $subjects = [
                                'physics' => 'Physics',
                                'chemistry' => 'Chemistry',
                                'mathematics' => 'Mathematics',
                                'geography' => 'Geography',
                                'civics' => 'Civics',
                                'swahili' => 'Swahili',
                                'english' => 'English',
                                'history' => 'History',
                                'biology' => 'Biology'
                            ];
                        @endphp

                        @foreach($subjects as $key => $name)
                            @php
                                $score = $student->$key ?? 0;
                            @endphp
                            <div class="p-4 border rounded-lg">
                                <div class="flex justify-between items-center mb-2">
                                    <h3 class="font-medium text-gray-900">{{ $name }}</h3>
                                    <span class="text-lg font-bold
                                        @if($score >= 70) text-green-600
                                        @elseif($score >= 50) text-yellow-600
                                        @else text-red-600
                                        @endif">
                                        {{ $score }}%
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full
                                        @if($score >= 70) bg-green-500
                                        @elseif($score >= 50) bg-yellow-500
                                        @else bg-red-500
                                        @endif"
                                        style="width: {{ min($score, 100) }}%">
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    @if($score >= 70) Excellent
                                    @elseif($score >= 50) Good
                                    @else Needs Improvement
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="bg-white rounded-lg shadow-sm border mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Performance Chart</h2>
                </div>
                <div class="p-6">
                    <canvas id="progressChart" style="height: 300px;"></canvas>
                </div>
            </div>

            <!-- Recommendations -->
            <div class="bg-white rounded-lg shadow-sm border mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Recommendations</h2>
                </div>
                <div class="p-6">
                    <div id="recommendations" class="space-y-4">
                        <!-- Recommendations will be inserted here -->
                    </div>
                </div>
            </div>

            <!-- Comments -->
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold text-gray-900">Leave a Comment</h2>
                </div>
                <div class="p-6">
                    @if (session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6">
                            <div class="flex items-center">
                                <span class="mr-2">✅</span>
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
                            <div class="font-medium mb-2">Please fix the following errors:</div>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('comments') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                                Your Comment
                            </label>
                            <textarea
                                id="comment"
                                name="feedback"
                                rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Write your comment here..."
                                required
                            ></textarea>
                        </div>
                        <div>
                            <button
                                type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors"
                            >
                                Submit Comment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        @if($student)
        // Student data
        const studentScores = {
            physics: {{ $student->physics ?? 0 }},
            chemistry: {{ $student->chemistry ?? 0 }},
            mathematics: {{ $student->mathematics ?? 0 }},
            geography: {{ $student->geography ?? 0 }},
            civics: {{ $student->civics ?? 0 }},
            swahili: {{ $student->swahili ?? 0 }},
            english: {{ $student->english ?? 0 }},
            history: {{ $student->history ?? 0 }},
            biology: {{ $student->biology ?? 0 }}
        };

        // Generate recommendations
        const failingSubjects = Object.keys(studentScores).filter(subject => studentScores[subject] < 50);
        const goodSubjects = Object.keys(studentScores).filter(subject => studentScores[subject] >= 70);

        const recommendationsDiv = document.getElementById('recommendations');

        if (failingSubjects.length > 0) {
            recommendationsDiv.innerHTML += `
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <span class="text-red-600 mr-3 text-lg">⚠️</span>
                        <div>
                            <h3 class="font-medium text-red-800 mb-1">Areas Needing Improvement</h3>
                            <p class="text-red-700">Focus more study time on: <strong>${failingSubjects.join(', ')}</strong></p>
                            <p class="text-red-600 text-sm mt-1">Consider getting additional help or tutoring in these subjects.</p>
                        </div>
                    </div>
                </div>
            `;
        }

        if (goodSubjects.length > 0) {
            recommendationsDiv.innerHTML += `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <span class="text-green-600 mr-3 text-lg">🎉</span>
                        <div>
                            <h3 class="font-medium text-green-800 mb-1">Strong Performance</h3>
                            <p class="text-green-700">Excellent work in: <strong>${goodSubjects.join(', ')}</strong></p>
                            <p class="text-green-600 text-sm mt-1">Keep up the great work in these subjects!</p>
                        </div>
                    </div>
                </div>
            `;
        }

        if (failingSubjects.length === 0) {
            recommendationsDiv.innerHTML += `
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <span class="text-blue-600 mr-3 text-lg">👏</span>
                        <div>
                            <h3 class="font-medium text-blue-800 mb-1">Great Job!</h3>
                            <p class="text-blue-700">You're passing all subjects. Continue working hard to maintain this performance.</p>
                        </div>
                    </div>
                </div>
            `;
        }

        // Create chart
        const ctx = document.getElementById('progressChart').getContext('2d');
        const subjects = Object.keys(studentScores);
        const scores = Object.values(studentScores);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: subjects.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    label: 'Score (%)',
                    data: scores,
                    backgroundColor: scores.map(score => {
                        if (score >= 70) return '#10b981';
                        if (score >= 50) return '#f59e0b';
                        return '#ef4444';
                    }),
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: { display: true, text: 'Score (%)' }
                    },
                    x: {
                        title: { display: true, text: 'Subjects' }
                    }
                }
            }
        });
        @endif
    </script>
</body>
</html>
@endsection
