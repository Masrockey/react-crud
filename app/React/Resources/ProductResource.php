<?php

namespace App\React\Resources;

use App\React\BaseResource;
use App\Models\Product;
use App\React\Fields\TextInput;
use App\React\Fields\Textarea;
use App\React\Fields\Select;
use App\React\Fields\Toggle;
use App\React\Columns\TextColumn;

class ProductResource extends BaseResource
{
    protected static ?string $model = Product::class;
    
    protected static ?string $navigationIcon = 'LucideFileText';

    public static function form(): array
    {
        return [
            \App\React\Fields\TextInput::make('name')->label('Name'),
            \App\React\Fields\Textarea::make('description')->label('Description'),
            \App\React\Fields\TextInput::make('price')->label('Price'),
            \App\React\Fields\TextInput::make('is_active')->label('Is Active'),
        ];
    }

    public static function table(): array
    {
        return [
            \App\React\Columns\TextColumn::make('name')->label('Name'),
            \App\React\Columns\TextColumn::make('description')->label('Description'),
            \App\React\Columns\TextColumn::make('price')->label('Price'),
            \App\React\Columns\TextColumn::make('is_active')->label('Is Active'),
        ];
    }
}