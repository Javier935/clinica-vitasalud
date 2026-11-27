<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Patrón de Diseño 1: SINGLETON
 * Garantiza una única instancia de conexión PDO hacia MySQL durante todo el ciclo de vida HTTP.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {
        $host    = getenv('DB_HOST') ?: '127.0.0.1';
        $port    = getenv('DB_PORT') ?: '3306';
        $dbName  = getenv('DB_NAME') ?: 'clinica_medica';
        $user    = getenv('DB_USER') ?: 'root';
        $pass    = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Protección real contra Inyección SQL
        ];

        // Soporte SSL opcional para bases de datos remotas en la nube (Aiven / Clever Cloud)
        if (getenv('DB_SSL_MODE') === 'REQUIRED') {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }

        try {
            $this->connection = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new RuntimeException('Error de conexión con la base de datos: ' . $e->getMessage());
        }
    }

    private function __clone() {}

    public function __wakeup(): void
    {
        throw new RuntimeException('No se permite deserializar una instancia Singleton.');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
