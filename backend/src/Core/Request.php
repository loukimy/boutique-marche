<?php
declare(strict_types=1);

namespace Doukkane\Core;

class Request
{
    private string $method;
    private string $uri;
    private array  $params = [];
    private array  $body   = [];
    private array  $query  = [];
    private ?array $parsedBody = null;

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $this->query  = $_GET;

        if ($this->method === 'PUT' || $this->method === 'DELETE') {
            $input = file_get_contents('php://input');
            if ($input) {
                $decoded = json_decode($input, true);
                $this->body = is_array($decoded) ? $decoded : [];
            }
        }
    }

    public function method(): string
    {
        return $this->method;
    }

    public function uri(): string
    {
        return $this->uri;
    }

    public function params(): array
    {
        return $this->params;
    }

    public function param(string $key): ?string
    {
        return $this->params[$key] ?? null;
    }

    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function body(): array
    {
        if ($this->parsedBody === null) {
            $this->parsedBody = $this->body;
            if (empty($this->parsedBody)) {
                $input = file_get_contents('php://input');
                if ($input) {
                    $decoded = json_decode($input, true);
                    $this->parsedBody = is_array($decoded) ? $decoded : [];
                }
            }
        }
        return $this->parsedBody;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body()[$key] ?? $this->query[$key] ?? $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$key] ?? null;
    }

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    public function isJson(): bool
    {
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        return str_contains($ct, 'application/json');
    }
}
