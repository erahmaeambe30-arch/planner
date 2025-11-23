<?php
// includes/config.php
// Update these values before deploying

if (!function_exists('config_env')) {
    function config_env(array $keys, $default = null)
    {
        foreach ($keys as $key) {
            $value = getenv($key);
            if ($value !== false && $value !== '') {
                return $value;
            }
        }
        return $default;
    }
}

define('DB_HOST', config_env(['DB_HOST', 'MYSQL_HOST', 'DATABASE_HOST'], '127.0.0.1'));
define('DB_USER', config_env(['DB_USER', 'MYSQL_USER', 'DATABASE_USER'], 'root'));
define('DB_PASS', config_env(['DB_PASS', 'MYSQL_PASSWORD', 'DATABASE_PASSWORD'], ''));
define('DB_NAME', config_env(['DB_NAME', 'MYSQL_DATABASE', 'MYSQL_DB', 'DATABASE_NAME'], 'wedding_planner'));
define('DB_PORT', (int) config_env(['DB_PORT', 'MYSQL_PORT', 'DATABASE_PORT'], 3306));
define('DB_SOCKET', config_env(['DB_SOCKET', 'MYSQL_SOCKET', 'DATABASE_SOCKET']));

// Optionally set site name, email
define('SITE_NAME', 'Wedding Planner');
define('ADMIN_EMAIL', 'admin@example.com');
