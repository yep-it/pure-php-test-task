<?php

namespace App\Core\Exceptions;

use Exception;
use Throwable;

class DatabaseException extends Exception
{
    public const int CODE_GENERAL = 1000;

    public function __construct(
        string $message = "Помилка при взаємодії з БД",
        int $code = self::CODE_GENERAL,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
