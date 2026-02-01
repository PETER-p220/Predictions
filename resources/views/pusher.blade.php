<!DOCTYPE html>
<html>
<head>
    <title>Laravel Pusher</title>
</head>
<body>
    <h1>Real-time Chat</h1>
    <div id="messages"></div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        window.Echo.channel('chat')
            .listen('.message.sent', (e) => {
                document.getElementById('messages').innerHTML += `<p>${e.message}</p>`;
            });
    </script>
</body>
</html>
