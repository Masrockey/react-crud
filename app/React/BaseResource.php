<?php

namespace App\React;

use Illuminate\Database\Eloquent\Builder;

abstract class BaseResource
{
    protected static ?string $model = null;

    protected static ?string $navigationIcon = 'LucideFileText';

    protected static ?string $navigationLabel = null;

    protected static ?string $navigationGroup = null;

    public static function getModel(): string
    {
        return static::$model;
    }

    public static function getLabel(): string
    {
        if (static::$navigationLabel) {
            return static::$navigationLabel;
        }

        return class_basename(static::$model);
    }

    public static function getSlug(): string
    {
        return str(static::getLabel())->plural()->kebab()->toString();
    }

    public static function getNavigationIcon(): string
    {
        return static::$navigationIcon;
    }

    public static function eloquentQuery(): Builder
    {
        $model = static::getModel();

        return $model::query();
    }

    /**
     * Define the fields for the resource form.
     */
    abstract public static function form(): array;

    /**
     * Define the columns for the resource table.
     */
    abstract public static function table(): array;
}
