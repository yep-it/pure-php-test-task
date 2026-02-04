<?php

namespace App\Core;

use App\Core\Exceptions\DatabaseException;
use App\Core\Exceptions\ValidationException;
use ErrorException;
use Throwable;

class ExceptionHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handle']);
        set_error_handler([self::class, 'handleError']);
    }

    public static function handle(Throwable $exception): never
    {
        $isAjax = self::isAjaxRequest();

        error_log(sprintf(
            "[%s] %s in %s:%d\nStack trace:\n%s",
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString()
        ));

        if ($exception instanceof ValidationException) {
            $code = 422;
            $message = $exception->getErrorsAsString();
            $errors = $exception->getErrors();
        } elseif ($exception instanceof DatabaseException) {
            $code = 500;
            $message = self::isDebug()
                ? $exception->getMessage()
                : 'A database error occurred. Please try again later.';
            $errors = [];
        } else {
            $code = 500;
            $message = self::isDebug()
                ? $exception->getMessage()
                : 'An unexpected error occurred. Please try again later.';
            $errors = [];
        }

        if ($isAjax) {
            Response::error($message, $code, $errors);
        }

        http_response_code($code);
        echo self::renderErrorPage($code, $message, $exception);
        exit;
    }

    /**
     * @throws ErrorException
     */
    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new ErrorException($message, 0, $severity, $file, $line);
    }

    private static function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
    }

    private static function isDebug(): bool
    {
        return ($_ENV['APP_DEBUG'] ?? 'false') === 'true';
    }

    private static function renderErrorPage(int $code, string $message, Throwable $exception): string
    {
        $debug = self::isDebug();
        $exceptionDetails = '';

        if ($debug) {
            $exceptionDetails = sprintf(
                '<div style="margin-top: 20px; padding: 20px; background: #f8f8f8; border-radius: 8px; text-align: left; max-width: 800px; margin-left: auto; margin-right: auto;">
                    <h3 style="margin-top: 0; color: #c0392b;">%s</h3>
                    <p><strong>File:</strong> %s:%d</p>
                    <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 4px; overflow-x: auto; font-size: 12px;">%s</pre>
                </div>',
                htmlspecialchars(get_class($exception) . ': ' . $exception->getMessage()),
                htmlspecialchars($exception->getFile()),
                $exception->getLine(),
                htmlspecialchars($exception->getTraceAsString())
            );
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error $code</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
        }
        h1 {
            font-size: 72px;
            margin: 0;
            color: #e74c3c;
        }
        p {
            font-size: 18px;
            color: #666;
            margin: 20px 0;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>$code</h1>
        <p>$message</p>
        <a href="/">← Back to Home</a>
        $exceptionDetails
    </div>
</body>
</html>
HTML;
    }
}
