<?php

namespace App\React\Fields;

use Illuminate\Support\Str;

abstract class Field
{
    protected string $name;
    protected string $label;
    protected string $type;
    protected bool $required = false;
    protected array $rules = [];
    protected $default = null;

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->label = Str::headline($name);
    }

    public static function make(string $name): static
    {
        return new static($name);
    }

    public function label(string $label): static
    {
        $this->label = $label;
        return $this;
    }

    public function required(bool $condition = true): static
    {
        $this->required = $condition;
        if ($condition) {
            $this->rules[] = 'required';
        }
        return $this;
    }

    public function rules(array|string $rules): static
    {
        if (is_string($rules)) {
            $rules = explode('|', $rules);
        }
        $this->rules = array_merge($this->rules, $rules);
        return $this;
    }

    public function default($value): static
    {
        $this->default = $value;
        return $this;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
            'type' => $this->type,
            'required' => $this->required,
            'rules' => $this->rules,
            'default' => $this->default,
        ];
    }
}
