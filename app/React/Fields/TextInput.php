<?php

namespace App\React\Fields;

class TextInput extends Field
{
    protected string $type = 'text';

    protected string $inputType = 'text';

    public function email(): static
    {
        $this->inputType = 'email';
        $this->rules[] = 'email';
        return $this;
    }

    public function password(): static
    {
        $this->inputType = 'password';
        return $this;
    }

    public function type(string $type): static
    {
        $this->inputType = $type;
        return $this;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'inputType' => $this->inputType,
        ]);
    }
}
