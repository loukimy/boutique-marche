<?php
declare(strict_types=1);

namespace Doukkane\Middleware;

use Doukkane\Core\Request;
use Doukkane\Core\Response;

class CsrfMiddleware
{
    public static function generateToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    public static function verify(Request $request): bool
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return true;
        }

        $token = $request->header('X-CSRF-Token') ?? $request->input('csrf_token');

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            Response::error('Token CSRF invalide', 403);
            return false;
        }

        return true;
    }
}
