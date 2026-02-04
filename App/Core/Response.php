<?php

namespace App\Core;

class Response
{

    public static function json(array $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success(string $message, array $data = []): never
    {
        self::json([
            'success' => true,
            'message' => $message,
            ...$data
        ]);
    }

    public static function error(string $message, int $code = 400, array $errors = []): never
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        self::json($response, $code);
    }

    public static function html(string $content, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: text/html; charset=utf-8');
        echo $content;
        exit;
    }
}
