
@extends('stms_dashboard')

@section('title', 'Dashboard')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-100 py-12 text-center rounded-lg mb-8">
    <h2 class="text-4xl font-bold">Welcome to SchoolSync</h2>
    <p class="text-lg mt-2 text-gray-700">Empowering Academic Success with Predictive Analytics</p>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Statistics Cards -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-2">Total Students</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalStudents }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-2">Total Teachers</h3>
        <p class="text-3xl font-bold text-green-600">{{ $totalTeachers }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-2">Average Performance</h3>
        <p class="text-3xl font-bold text-orange-600">{{ number_format($averagePerformance, 1) }}%</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-2">At-Risk Students</h3>
        <p class="text-3xl font-bold text-red-600">{{ $atRiskStudents }}</p>
    </div>
</div>

<!-- Recent Alerts -->
<section class="bg-white p-6 rounded-lg shadow-md mb-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">Recent Alerts</h3>
        <button id="toggle-notifications" class="text-blue-600 hover:underline">Show/Hide</button>
    </div>
    <ul id="notifications-list" class="space-y-2 hidden">
        @foreach($alerts as $alert)
        <li>
            <a href="{{ route('alerts.show', $alert->id) }}" class="text-gray-600 hover:text-blue-600">
                {{ $alert->message }}
            </a>
        </li>
        @endforeach
    </ul>
</section>

<!-- Performance Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-4">Performance Trends</h3>
        <canvas id="performanceChart"></canvas>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-4">Subject Distribution</h3>
        <canvas id="subjectChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Toggle notifications
    document.getElementById('toggle-notifications').addEventListener('click', function() {
        document.getElementById('notifications-list').classList.toggle('hidden');
    });

    // Performance Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    new Chart(performanceCtx, {
        type: 'line',
        data: {!! json_encode($performanceData) !!},
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Subject Chart
    const subjectCtx = document.getElementById('subjectChart').getContext('2d');
    new Chart(subjectCtx, {
        type: 'bar',
        data: {!! json_encode($subjectData) !!},
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush