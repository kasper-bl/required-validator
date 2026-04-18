<?php

namespace RequiredValidator;

class Validator
{
    private array $errors = [];
    private array $fields = [];
    private array $rules = [];

    public function __construct(array $fields, array $rules)
    {
        $this->fields = $fields;
        $this->rules = $rules;
        $this->validate();
    }

    private function validate(): void
    {
        foreach ($this->rules as $fieldName => $fieldValidators) {
            $this->validateField($fieldName, $fieldValidators);
        }
    }

    private function validateField(string $fieldName, array $fieldValidators): void
    {
        foreach ($fieldValidators as $validatorName) {
            if ($validatorName === 'required') {
                $validator = new RequiredValidator(
                    $fieldName,
                    $this->fields[$fieldName] ?? null,
                    [],
                    null
                );
                
                if (!$validator->rule()) {
                    $this->errors[$fieldName][] = $validator->validate();
                }
            }
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return (bool)count($this->errors);
    }
}