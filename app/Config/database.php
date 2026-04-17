<?php
/**
 * CakePHP 2 database configuration.
 */

class DATABASE_CONFIG
{
    public $default;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: 'db';
        $port = (int)(getenv('DB_PORT') ?: 3306);
        $name = getenv('DB_NAME') ?: 'utm_app';
        $user = getenv('DB_USER') ?: 'cake';
        $pass = getenv('DB_PASS') ?: 'cake';

        $this->default = array(
            'datasource' => 'Database/Mysql',
            'persistent' => false,
            'host' => $host,
            'port' => $port,
            'login' => $user,
            'password' => $pass,
            'database' => $name,
            'prefix' => '',
            'encoding' => 'utf8mb4',
        );
    }
}
