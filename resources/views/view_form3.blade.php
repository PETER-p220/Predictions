@extends('admin-dashboard')
@section('title', 'View Form Three Students')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage User</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <h1 class="text-2xl font-bold text-center mt-6">Total Form Three Students</h1>

    <div class="container mx-auto mt-8 px-4">
        <!-- Wrapper for horizontal scrolling on small screens -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md text-xs">
                <thead class="bg-yellow-500">
                    <tr>
                        <th class="py-2 px-2 text-left font-semibold text-gray-800">CDN#</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Sex</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Avg</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Phys</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-800">Chem</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Bio</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Geo</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Math</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Kisw</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Eng</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Hist</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Civ</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($userEdit as $user)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 px-2 text-gray-700">{{ $user->candidate_no }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->sex }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->average }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->physics }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->chemistry }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->biology }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->geography }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->mathematics }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->swahili }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->english }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->history }}</td>
                        <td class="py-2 px-2 text-gray-700">{{ $user->civics }}</td>
                        <td class="py-2 px-2 text-gray-700 flex space-x-1">
                            <a href="edit_form3/{{ $user->id }}">
                                <button class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Edit</button>
                            </a>
                            <a href="delete_form3/{{ $user->id }}">
                                <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                            </a>
                            <a href="view_form3/{{ $user->id }}">
                                <button class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">View</button>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Note: The elements 'img', 'notify', and 'user' are not present in the HTML.
        // Adjust the script as needed or remove if not required.
        /*
        var img = document.getElementById("img");
        var notify = document.getElementById("notify");
        var user = document.getElementById("user");
        */
    </script>
</body>
</html>
@endsection
