<!DOCTYPE html>
<html>
<head>
    <title>Тест Чата</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Ожидаем новое сообщение...</h1>

    <script>
        Echo.channel('chat.2')
            .listen('NewMessageSent', (e) => {
                console.log('Новое сообщение:', e);
                alert('Новое сообщение: ' + e.message.message);
            });
    </script>
</body>
</html>
