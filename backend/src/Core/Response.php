<?php
declare(strict_types=1);

namespace Doukkane\Core;

class Response
{
    public static function json(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success(mixed $data = null, int $code = 200): void
    {
        self::json(['success' => true, 'data' => $data], $code);
    }

    public static function error(string $message, int $code = 400, array $errors = []): void
    {
        $payload = ['success' => false, 'error' => $message];
        if (!empty($errors)) {
            $payload['errors'] = $errors;
        }
        self::json($payload, $code);
    }

    public static function created(mixed $data = null): void
    {
        self::json(['success' => true, 'data' => $data], 201);
    }

    public static function noContent(): void
    {
        http_response_code(204);
        exit;
    }
}
