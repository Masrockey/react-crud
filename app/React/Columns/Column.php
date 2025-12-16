<?php

namespace App\React\Columns;

use Illuminate\Support\Str;

abstract class Column
{
    protected string $name;
    protected string $label;
    protected bool $sortable = false;
    protected bool $searchable = false;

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

    public function sortable(bool $condition = true): static
    {
        $this->sortable = $condition;
        return $this;
    }

    public function searchable(bool $condition = true): static
    {
        $this->searchable = $condition;
        return $this;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
            'sortable' => $this->sortable,
            'searchable' => $this->searchable,
            'type' => class_basename(static::class),
        ];
    }
}
