<?php


class Database
{
    private static ?mysqli $instance = null;

    public static function getConnection(): mysqli
    {
        if (self::$instance === null) {
            self::$instance = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if (self::$instance->connect_error) {
                die('Conexión fallida: ' . self::$instance->connect_error);
            }

            self::$instance->set_charset('utf8mb4');
        }

        return self::$instance;
    }
}
