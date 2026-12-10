<?php
namespace App\Core;

class Validator
{
    private array $errors = [];

    public function __construct(private array $data) {}

    public function required(string $f, ?string $l = null): self
    {
        if (!isset($this->data[$f]) || $this->data[$f] === '' || $this->data[$f] === null)
            $this->errors[$f] = ($l ?? $f) . ' is required.';
        return $this;
    }

    public function email(string $f, ?string $l = null): self
    {
        if (!empty($this->data[$f]) && !filter_var($this->data[$f], FILTER_VALIDATE_EMAIL))
            $this->errors[$f] = ($l ?? $f) . ' is invalid.';
        return $this;
    }

    public function min(string $f, int $n, ?string $l = null): self
    {
        if (!empty($this->data[$f]) && strlen((string) $this->data[$f]) < $n)
            $this->errors[$f] = ($l ?? $f) . " must be at least {$n} characters.";
        return $this;
    }

    public function numeric(string $f, ?string $l = null): self
    {
        if (isset($this->data[$f]) && $this->data[$f] !== '' && !is_numeric($this->data[$f]))
            $this->errors[$f] = ($l ?? $f) . ' must be numeric.';
        return $this;
    }

    public function in(string $f, array $allowed, ?string $l = null): self
    {
        if (!empty($this->data[$f]) && !in_array($this->data[$f], $allowed, true))
            $this->errors[$f] = ($l ?? $f) . ' has invalid value.';
        return $this;
    }

    public function fails(): bool { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }
}