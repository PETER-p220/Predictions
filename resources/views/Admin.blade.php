@extends('admin-dashboard')

@section('hideSidebar', true)

@section('title', 'Welcome')

@section('content')
<!-- Main Content -->
<main class="flex-1 overflow-y-auto p-6 bg-gray-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100 text-center">
        <h1 class="text-2xl font-bold text-gray-900">Welcome, Admin!</h1>
    </div>
</main>
@endsection
