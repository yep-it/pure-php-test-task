<?php
namespace App\Core;

use App\Core\Exceptions\DatabaseException;
use PDO;
use PDOException;

class Database
{
    private ?PDO $pdo = null;

    /**
     *
     * @throws DatabaseException
     */
    public function connect(): PDO
    {
        if ($this->pdo === null) {
            $host = $_ENV['DB_HOST'] ?? '';
            $db = $_ENV['DB_NAME'] ?? '';
            $user = $_ENV['DB_USER'] ?? '';
            $pass = $_ENV['DB_PASS'] ?? '';

            if (empty($host) || empty($db) || empty($user)) {
                throw new DatabaseException('Необхідно додати конфігурацію підключення к БД в .env файл.');
            }

            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                $this->pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                throw new DatabaseException(
                    'Помилка підключення к БД: ' . $e->getMessage(),
                    (int) $e->getCode(),
                    $e
                );
            }
        }
        return $this->pdo;
    }
}
