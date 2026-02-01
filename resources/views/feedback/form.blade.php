<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel Pusher Notification</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #notification {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    <div id="notification" class="fixed top-6 right-6 bg-green-500 text-white px-6 py-4 rounded shadow-lg z-50"></div>

    @auth
        <div class="w-full max-w-lg bg-white p-6 rounded shadow-md">
            <h1 class="text-2xl font-bold mb-4 text-gray-800 text-center">Send a Message</h1>
            <form id="message-form" class="space-y-4">
                <div>
                    <label for="receiver_id" class="block text-gray-700 font-semibold mb-1">Select Receiver</label>
                    <select name="receiver_id" id="receiver_id" required class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                        @foreach (\App\Models\User::where('id', '!=', auth()->id())->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="content" class="block text-gray-700 font-semibold mb-1">Message</label>
                    <textarea name="content" id="content" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition duration-200">Send Message</button>
            </form>
        </div>
    @endauth

    <script>
        @auth
            Echo.private('user.{{ auth()->id() }}')
                .listen('MessageSent', (e) => {
                    $('#notification')
                        .text(`📩 New message from User ${e.sender_id}: ${e.content}`)
                        .fadeIn()
                        .delay(5000)
                        .fadeOut();
                });
        @endauth

        $('#message-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '/api/messages',
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.message);
                    $('#message-form')[0].reset();
                },
                error: function(xhr) {
                    alert('Error sending message');
                }
            });
        });
    </script>
</body>
</html>
