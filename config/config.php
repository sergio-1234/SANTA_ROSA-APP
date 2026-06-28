<?php
// santarosa/config/config.php

// Configuración de la Base de Datos para XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Usuario por defecto en XAMPP
define('DB_PASS', '');     // Contraseña por defecto en XAMPP
define('DB_NAME', 'santarosa');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la URL Base del proyecto
// Ajusta esto si tu carpeta en htdocs tiene otro nombre
define('BASE_URL', 'http://localhost/santarosa/');

// Configuración del Bot de Telegram para las notificaciones
// Deberás reemplazar estos valores cuando crees tu bot en BotFather
define('TELEGRAM_BOT_TOKEN', '8720653618:AAHI3-kw_KzeavXoXstQy4UmdAeCtfdcg-A');
define('TELEGRAM_CHAT_ID', '8866614727');
?>