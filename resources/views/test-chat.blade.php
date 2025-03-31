<!DOCTYPE html>
<html>
<head>
    <title>Тест Чата</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/css/app.css">
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="/js/app.js" defer></script>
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
