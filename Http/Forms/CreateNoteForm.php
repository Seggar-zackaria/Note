<?php

namespace HTTP\Forms;

use Core\Validator;

class CreateNoteForm extends Form
{
    public function __construct(public array $attributes)
    {
        $this->validateRules();
    }

    protected function validateRules()
    {
        if (!Validator::string($this->attributes['title'], 1, 100)) {
            $this->errors['title'] = 'A title of no more than 100 characters is required.';
        }
        if (!Validator::string($this->attributes['description'], 1, 1000)) {
            $this->errors['description'] = 'A description of no more than 1000 characters is required.';
        }
    }





}


