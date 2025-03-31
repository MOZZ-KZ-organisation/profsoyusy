<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Тест Поддержки</title>

    <!-- Pusher CDN -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>

    <!-- Laravel Echo через CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.3/echo.iife.js" integrity="sha512-fK8WyQ2A8h/dz1rXhMEqM47mQbVf/F4v4aCjENAPX18yNzYfXq2s9bKi5m8FdbAvOCMNjB2SpIcvWJ7fPg5NUA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <div class="container">
        <h1>Чат с поддержкой</h1>
        <ul id="messages" class="list-group">
            <!-- Новые сообщения будут добавляться сюда -->
        </ul>
    </div>

    <script>
        // const userId = {{ $userId }};
    
        Pusher.logToConsole = true;
    
        const echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env('PUSHER_APP_KEY') }}',
            cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
            forceTLS: true
        });
    
        // Подключаемся к приватному каналу
        echo.private('chat.2')
            .listen('.support-message-sent', function (data) {
                const messageList = document.getElementById('messages');
                const newMessage = document.createElement('li');
                newMessage.classList.add('list-group-item');
    
                // Отображаем имя отправителя и сообщение
                newMessage.innerText = `${data.created_at} | ${data.sender_name}: ${data.message}`;
                messageList.prepend(newMessage);
            });
    </script>    
</body>
</html>
