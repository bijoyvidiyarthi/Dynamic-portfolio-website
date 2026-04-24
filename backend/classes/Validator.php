<?php
declare(strict_types=1);

namespace App;

/**
 * Tiny rule-based validator. Rules:
 *   required, string, int, max:N, min:N, email, url, in:a,b,c, slug, bool
 */
final class Validator
{
    private array $errors = [];

    public function __construct(private array $data, private array $rules) {}

    public function validate(): bool
    {
        foreach ($this->rules as $field => $ruleSet) {
            $rules = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            $value = $this->data[$field] ?? null;
            foreach ($rules as $rule) {
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }
                $this->applyRule($field, $rule, $param, $value);
            }
        }
        return $this->errors === [];
    }

    private function applyRule(string $field, string $rule, ?string $param, mixed $value): void
    {
        switch ($rule) {
            case 'required':
                if ($value === null || $value === '' || (is_array($value) && $value === [])) {
                    $this->errors[$field][] = ucfirst($field) . ' is required.';
                }
                break;
            case 'string':
                if ($value !== null && !is_string($value)) {
                    $this->errors[$field][] = ucfirst($field) . ' must be a string.';
                }
                break;
            case 'int':
                if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->errors[$field][] = ucfirst($field) . ' must be an integer.';
                }
                break;
            case 'bool':
                if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) === null) {
                    $this->errors[$field][] = ucfirst($field) . ' must be boolean.';
                }
                break;
            case 'max':
                $max = (int)$param;
                if (is_string($value) && mb_strlen($value) > $max) {
                    $this->errors[$field][] = ucfirst($field) . " must be at most $max characters.";
                } elseif (is_numeric($value) && (int)$value > $max) {
                    $this->errors[$field][] = ucfirst($field) . " must be at most $max.";
                }
                break;
            case 'min':
                $min = (int)$param;
                if (is_string($value) && mb_strlen($value) < $min) {
                    $this->errors[$field][] = ucfirst($field) . " must be at least $min characters.";
                } elseif (is_numeric($value) && (int)$value < $min) {
                    $this->errors[$field][] = ucfirst($field) . " must be at least $min.";
                }
                break;
            case 'email':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = ucfirst($field) . ' must be a valid email.';
                }
                break;
            case 'url':
                if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->errors[$field][] = ucfirst($field) . ' must be a valid URL.';
                }
                break;
            case 'in':
                $opts = explode(',', (string)$param);
                if ($value !== null && $value !== '' && !in_array((string)$value, $opts, true)) {
                    $this->errors[$field][] = ucfirst($field) . ' is not a valid option.';
                }
                break;
            case 'slug':
                if ($value !== null && $value !== '' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string)$value)) {
                    $this->errors[$field][] = ucfirst($field) . ' must be a slug (lowercase, hyphens).';
                }
                break;
        }
    }

    public function errors(): array { return $this->errors; }

    public function firstErrors(): array
    {
        $first = [];
        foreach ($this->errors as $field => $msgs) {
            $first[$field] = $msgs[0];
        }
        return $first;
    }
}
