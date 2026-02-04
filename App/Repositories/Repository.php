<?php

namespace App\Repositories;

use App\Core\Database;
use App\Core\Exceptions\DatabaseException;
use PDO;

abstract class Repository
{
    protected PDO $pdo;
    protected string $table;
    protected string $orderBy = 'id DESC';

    /**
     * @throws DatabaseException
     */
    public function __construct(Database $database)
    {
        $this->pdo = $database->connect();
    }

}
