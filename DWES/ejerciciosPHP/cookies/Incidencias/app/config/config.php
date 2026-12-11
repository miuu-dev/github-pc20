<?php
declare(strict_types=1);

// conexión a la bbdd -> CLAVE - VALOR
define('DB_HOST', 'db');
define('DB_NAME', 'incidencias_tic');
define('DB_USER', 'root');
define('DB_PWD', 'itssm1uu07_@PHPmyAdmin');
define('DB_CHARSET', 'utf8mb4');


// Cookies -> CLAVE - VALOR
define('COOKIE_EMAIL', 'guardar_email');
define('COOKIE_EMAIL_DURACION', 30 * 24 * 60 * 60); // 30 días