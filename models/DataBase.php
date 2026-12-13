<?php

class DataBase
{
    private static ?PDO $pdo = null;

    /**
     * Devuelve una única conexión PDO a la base de datos MySQL de Azure.
     */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../config/config.php';
            $db = $config['db'];

            $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";

            $options = [
                PDO::MYSQL_ATTR_SSL_CA       => __DIR__ . '/../assets/DigiCertGlobalRootG2.crt.pem',
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
            } catch (PDOException $e) {
                error_log('Error de conexión a la base de datos: ' . $e->getMessage());
                http_response_code(500);
                exit('No fue posible conectar con la base de datos.');
            }
        }

        return self::$pdo;
    }
}
