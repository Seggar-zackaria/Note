<?php

namespace HTTP\Forms;

use Core\Validator;


class LoginForm extends Form
{

    public function __construct(public array $attributes)
    {
        $this->validateRules();
    }

    protected function validateRules()
    {
        if (!validator::email($this->attributes['email'])) {
            $this->errors['email'] = "email is required ";
        }
        if (!validator::string($this->attributes['password'])) {
                        $this->errors['password'] = 'provide a valid password and email';
        }
    }

}