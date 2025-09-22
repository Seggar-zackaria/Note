<?php

namespace HTTP\Forms;

use Core\ValidationException;

abstract class Form
{
    protected array $errors = [];

    public static function validate(array $attributes)
    {
        $instance = new static($attributes);

        $instance->validateRules();

        return $instance;
    }

    protected function validateRules()
    {

    }

    public function throw()
    {
        ValidationException::throw($this->errors(), $this->attributes);
    }

    public function failed(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function error($field, $message)
    {
        $this->errors[$field] = $message;
        return $this;
    }
}