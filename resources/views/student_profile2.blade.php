@extends('homepage')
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
<body class="bg-black text-gray-200 min-h-screen flex items-center justify-center">
    <div class="container mx-auto p-8 bg-gray-800 rounded-lg shadow-2xl">
        <h1 class="text-4xl font-bold text-center text-blue-400 mb-8">Student Profile</h1>

        @if(!$student)
            <div class="bg-red-600 p-4 rounded-lg text-white">
                No student data available
            </div>
        @else
            <!-- Student Details Section -->
            <div class="bg-green-600 rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-semibold text-white mb-4">Student Details</h2>
                <table class="w-full table-auto border-collapse text-left">
                    <tbody>
                        <tr class="border-b border-gray-700">
                            <th class="py-3 px-2 text-white font-semibold">Candidate No:</th>
                            <td class="py-3 px-2 text-white">{{ $student[0] ?? 'N/A' }}</td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <th class="py-3 px-2 text-white font-semibold">Sex:</th>
                            <td class="py-3 px-2 text-white">{{ $student[1] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th class="py-3 px-2 text-white font-semibold">Average Score:</th>
                            <td class="py-3 px-2 text-white">{{ $student[11] ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Student Results Horizontal Table -->
            <div class="bg-red-700 rounded-lg shadow-lg p-1 mb-8 overflow-x-auto">
                <h2 class="text-2xl font-semibold text-white mb-4">Student Prediction Results</h2>
                <table class="w-full table-auto border-collapse text-center min-w-max">
                    <thead class="bg-red-800 text-white">
                        <tr>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Subject</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Physics</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Chemistry</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Mathematics</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Geography</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Civics</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Swahili</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">English</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">History</th>
                            <th class="py-4 px-6 font-bold uppercase text-sm">Biology</th>
                        </tr>
                    </thead>
                    <tbody class="bg-red-600">
                        <tr class="transition-all duration-300 hover:bg-red-500">
                            <td class="py-4 px-6 font-semibold text-white border-t border-gray-700">Score</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[2] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[3] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[4] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[5] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[6] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[7] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[8] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[9] ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-white border-t border-gray-700">{{ $student[10] ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Progress Chart Section -->
            <div class="bg-gray-900 rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-semibold text-blue-300 mb-4">Predicted Student Progress</h2>
                <canvas id="progressChart" class="w-full h-64"></canvas>
            </div>

            <!-- Recommendations Section -->
            <div class="bg-red-600 text-white rounded-lg shadow-lg p-6 mb-8 transform transition-all duration-300 hover:shadow-xl">
                <h2 class="text-2xl font-semibold mb-4 flex items-center">
                    <span class="mr-2">📚</span> Recommendations
                </h2>
                <div class="bg-white bg-opacity-10 rounded-md p-4">
                    <p id="failureSubjects" class="text-lg font-medium leading-relaxed">
                        No failing subjects identified.
                    </p>
                </div>
            </div>
            <form action="comments" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label for="comment" class="block mb-2 text-sm font-medium text-white">Your Comment</label>
            <textarea id="comment" name="feedback" rows="4" class="w-full p-3 text-gray-100 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Write comments here..."></textarea>
        </div>

        <div class="text-right">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-black font-bold py-2 px-4 rounded">
                Submit Comment
            </button>
        </div>
    </form>
    <br>
    <br>

            <!-- Back Button -->
            <div class="text-center">
                <a href="{{ url('homepage') }}" class="inline-block w-full text-black bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Back</a>
            </div>
        @endif

        <!-- Chart.js Script -->
        @if($student)

        <script>
            const scores = [
                {{ $student[2] ?? 0 }},
                {{ $student[3] ?? 0 }},
                {{ $student[4] ?? 0 }},
                {{ $student[5] ?? 0 }},
                {{ $student[6] ?? 0 }},
                {{ $student[7] ?? 0 }},
                {{ $student[8] ?? 0 }},
                {{ $student[9] ?? 0 }},
                {{ $student[10] ?? 0 }}
            ];
            const subjects = ['Physics', 'Chemistry', 'Mathematics', 'Geography', 'Civics', 'Swahili', 'English', 'History', 'Biology'];

            // Identify failing subjects
            const failingSubjects = subjects.filter((subject, index) => scores[index] < 40);
            const recommendationElement = document.getElementById('failureSubjects');

            if (failingSubjects.length > 0) {
                recommendationElement.innerHTML = `<span class="text-red-200">⚠ Attention:</span> You need to focus on: <span class="font-bold text-yellow-200">${failingSubjects.join(', ')}</span>`;
            } else {
                recommendationElement.innerHTML = `<span class="text-green-200">🎉 Excellent!</span> You have passed all subjects!`;
            }

            // Render Chart
            const ctx = document.getElementById('progressChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: subjects,
                    datasets: [{
                        label: 'Scores',
                        data: scores,
                        backgroundColor: scores.map(score => score < 40 ? 'rgba(239, 68, 68, 0.8)' : 'rgba(59, 130, 246, 0.8)'),
                        borderColor: scores.map(score => score < 40 ? 'rgba(220, 38, 38, 1)' : 'rgba(37, 99, 235, 1)'),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Score' } },
                        x: { title: { display: true, text: 'Subjects' } }
                    }
                }
            });
        </script>
        @endif
    </body>
</html>
@endsection
