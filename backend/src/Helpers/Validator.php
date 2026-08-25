<?php
declare(strict_types=1);

namespace Doukkane\Helpers;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (!isset($this->data[$field]) || (is_string($this->data[$field]) && trim($this->data[$field]) === '')) {
            $this->errors[$field] = "{$label} est obligatoire";
        }
        return $this;
    }

    public function string(string $field, int $max = 255, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && !is_string($this->data[$field])) {
            $this->errors[$field] = "{$label} doit être une chaîne de caractères";
        } elseif (isset($this->data[$field]) && strlen($this->data[$field]) > $max) {
            $this->errors[$field] = "{$label} ne doit pas dépasser {$max} caractères";
        }
        return $this;
    }

    public function email(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} n'est pas un email valide";
        }
        return $this;
    }

    public function numeric(string $field, float $min = 0, float $max = PHP_FLOAT_MAX, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field])) {
            if (!is_numeric($this->data[$field])) {
                $this->errors[$field] = "{$label} doit être numérique";
            } elseif ((float)$this->data[$field] < $min) {
                $this->errors[$field] = "{$label} doit être supérieur ou égal à {$min}";
            } elseif ((float)$this->data[$field] > $max) {
                $this->errors[$field] = "{$label} doit être inférieur ou égal à {$max}";
            }
        }
        return $this;
    }

    public function integer(string $field, int $min = 0, int $max = PHP_INT_MAX, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field])) {
            if (!ctype_digit((string)$this->data[$field]) && !is_int($this->data[$field])) {
                $this->errors[$field] = "{$label} doit être un entier";
            } elseif ((int)$this->data[$field] < $min) {
                $this->errors[$field] = "{$label} doit être supérieur ou égal à {$min}";
            } elseif ((int)$this->data[$field] > $max) {
                $this->errors[$field] = "{$label} doit être inférieur ou égal à {$max}";
            }
        }
        return $this;
    }

    public function unique(string $field, string $table, string $column = '', int $exceptId = 0, string $label = ''): self
    {
        $label  = $label ?: $field;
        $column = $column ?: $field;

        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            $db = \Doukkane\Core\Database::getInstance()->getPdo();
            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
            $params = [$this->data[$field]];

            if ($exceptId > 0) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() > 0) {
                $this->errors[$field] = "{$label} existe déjà";
            }
        }
        return $this;
    }

    public function inArray(string $field, array $allowed, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && !in_array($this->data[$field], $allowed, true)) {
            $this->errors[$field] = "{$label} doit être parmi : " . implode(', ', $allowed);
        }
        return $this;
    }

    public function boolean(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && !is_bool($this->data[$field]) && !in_array($this->data[$field], [0, 1, '0', '1', 'true', 'false'], true)) {
            $this->errors[$field] = "{$label} doit être un booléen";
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return reset($this->errors) ?: '';
    }
}
