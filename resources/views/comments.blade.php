@extends('admin-dashboard')

@section('title', 'User Comments')

@section('content')
<!-- Main Content -->
<main class="flex-1 overflow-y-auto p-6 bg-gray-50">
    <div class="container mx-auto space-y-6">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 p-4 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 p-4 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Search and Filter Bar -->
        <div class="flex justify-between items-center">
            <div class="flex space-x-4">
                <div class="relative">
                    <input type="text" id="search" placeholder="Search comments..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <select id="sort" class="bg-red-500 px-6 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="latest">Sort by: Latest</option>
                    <option value="oldest">Oldest</option>
                    <option value="id">Comment ID</option>
                </select>
            </div>
        </div>

        <!-- Comments List -->
        <div class="space-y-4">
            @forelse ($comments as $comment)
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 hover:shadow-md transition-all duration-300 border border-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($comment->created_at)->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="flex space-x-2">
                            <form id="delete-form-{{ $comment->id }}" action="{{ route('comments', $comment->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete({{ $comment->id }})" class="text-red-500 hover:text-red-600 focus:outline-none" title="Delete Comment">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            <a href="{{ route('comments', $comment->id) }}" class="text-indigo-500 hover:text-indigo-600 focus:outline-none" title="Reply to Comment">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300">{{ $comment->feedback }}</p>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 text-center text-gray-500 dark:text-gray-400 border border-gray-100">
                    No comments found.
                </div>
            @endforelse
        </div>
    </div>
</main>

<script>
    function confirmDelete(commentId) {
        if (confirm('Are you sure you want to delete this comment?')) {
            document.getElementById(`delete-form-${commentId}`).submit();
        }
    }

    // Client-Side Search
    document.getElementById('search').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const comments = document.querySelectorAll('.space-y-4 > div');
        comments.forEach(comment => {
            const text = comment.querySelector('p').textContent.toLowerCase();
            comment.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Client-Side Sort
    document.getElementById('sort').addEventListener('change', function(e) {
        const sortValue = e.target.value;
        const commentsContainer = document.querySelector('.space-y-4');
        const comments = Array.from(commentsContainer.children);

        comments.sort((a, b) => {
            if (sortValue === 'id') {
                // Extract comment ID from route (if displayed) or use data attribute
                const idA = parseInt(a.querySelector('form').id.match(/\d+/)[0]);
                const idB = parseInt(b.querySelector('form').id.match(/\d+/)[0]);
                return idA - idB;
            } else if (sortValue === 'oldest') {
                const dateA = new Date(a.querySelector('.text-sm').textContent);
                const dateB = new Date(b.querySelector('.text-sm').textContent);
                return dateA - dateB;
            } else {
                const dateA = new Date(a.querySelector('.text-sm').textContent);
                const dateB = new Date(b.querySelector('.text-sm').textContent);
                return dateB - dateA;
            }
        });

        comments.forEach(comment => commentsContainer.appendChild(comment));
    });
</script>
@endsection
