# Laravel React CRUD Starter

A powerful starter kit combining **Laravel 12**, **Inertia.js**, **React**, and **Tailwind CSS 4**.

This kit includes a **Filament-like CRUD Generator** that allows you to scaffold full resource management interfaces (Controller, Model, Migration, generic React Views) with a single command.

## Features

-   **Stack**: Laravel 12, Inertia.js 2.0, React 19, Tailwind CSS 4, Shadcn/ui.
-   **Authentication**: Complete authentication system (Laravel Breeze/Fortify).
-   **Auto-CRUD**: Generate full admin panels by defining "Resources" in PHP.
-   **Dynamic UI**: Generic React components (`Dynamictable`, `DynamicForm`) renders your PHP configuration.

## Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/Masrockey/react-crud.git
    cd react-crud
    ```

2.  **Install PHP Dependencies**
    ```bash
    composer install
    ```

3.  **Install Node Dependencies**
    ```bash
    npm install
    ```

4.  **Setup Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    ```

5.  **Run Development Server**
    ```bash
    npm run dev
    # In another terminal:
    php artisan serve
    ```

## Usage: Auto-Generated CRUD

The killer feature of this starter kit is the `make:react-resource` command. It inspects your database table and generates a full CRUD interface.

### 1. Create a Model & Migration
First, create your standard Laravel model.

```bash
php artisan make:model Category -m
```

Define your schema in the migration file:

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->boolean('is_visible')->default(true);
    $table->timestamps();
});
```

Run the migration:
```bash
php artisan migrate
```

### 2. Generate the Resource
Run the generator command with the `--generate` flag to auto-fill fields based on your database columns.

```bash
php artisan make:react-resource Category --generate
```

This command will:
-   Create `App/React/Resources/CategoryResource.php`.
-   Create `App/Http/Controllers/CategoryController.php`.
-   Add routes to `routes/web.php`.
-   **Automatically add "Categories" to your Sidebar**.

### 3. Customize the Resource
Open `App/React/Resources/CategoryResource.php` to customize the form and table.

```php
public static function form(): array
{
    return [
        TextInput::make('name')->required(),
        Textarea::make('description'),
        Toggle::make('is_visible')->label('Visible on Site'),
    ];
}

public static function table(): array
{
    return [
        TextColumn::make('name')->sortable()->searchable(),
        TextColumn::make('is_visible')->label('Visibility'),
        TextColumn::make('created_at')->label('Created'),
    ];
}
```

### 4. Done!
Visit `/categories` in your browser. You have a fully functional CRUD system.
