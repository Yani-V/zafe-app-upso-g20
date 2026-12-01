<?php
// ZAFE - config.php (versión para la nube: lee variables de entorno)

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'gestor_stock');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

define('RESEND_API_KEY', getenv('RESEND_API_KEY') ?: '');
define('EMAIL_AVISOS', getenv('EMAIL_AVISOS') ?: '');
define('RESEND_FROM', getenv('RESEND_FROM') ?: 'onboarding@resend.dev');
define('RESEND_TO', getenv('RESEND_TO') ?: '');

define('ENTORNO', getenv('ENTORNO') ?: 'desarrollo');
