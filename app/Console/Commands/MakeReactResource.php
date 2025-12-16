<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MakeReactResource extends Command
{
    protected $signature = 'make:react-resource {name} {--generate} {--force}';
    protected $description = 'Create a new React Resource, Controller and Frontend scaffolding';

    public function handle()
    {
        $name = $this->argument('name');
        $modelName = Str::studly($name);
        $resourceName = $modelName . 'Resource';
        $controllerName = $modelName . 'Controller';

        // 1. Create Resource Class
        $this->createResource($modelName, $resourceName);

        // 2. Create Controller
        $this->createController($modelName, $controllerName, $resourceName);

        // 3. Register Routes
        $this->registerRoutes($modelName, $controllerName);

        // 4. Update Sidebar
        $this->updateSidebar($modelName);

        $this->info("React Resource [{$resourceName}] created successfully!");
    }

    protected function createResource($modelName, $resourceName)
    {
        $path = app_path("React/Resources/{$resourceName}.php");
        $this->makeDirectory($path);

        if (File::exists($path) && !$this->option('force')) {
            $this->error("Resource {$resourceName} already exists!");
            return;
        }

        $fields = '[]';
        $columns = '[]';

        if ($this->option('generate')) {
            $modelClass = "App\\Models\\{$modelName}";
            if (class_exists($modelClass)) {
                $instance = new $modelClass;
                $table = $instance->getTable();
                $schema = Schema::getColumnListing($table);

                $generatedFields = [];
                $generatedColumns = [];

                foreach ($schema as $column) {
                    if (in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at', 'password', 'remember_token'])) {
                        continue;
                    }

                    $type = Schema::getColumnType($table, $column);
                    $label = Str::headline($column);

                    // Map types
                    $fieldType = 'TextInput';
                    if ($type === 'text')
                        $fieldType = 'Textarea';
                    if ($type === 'boolean')
                        $fieldType = 'Toggle';

                    $generatedFields[] = "            \\App\\React\\Fields\\{$fieldType}::make('{$column}')->label('{$label}'),";
                    $generatedColumns[] = "            \\App\\React\\Columns\\TextColumn::make('{$column}')->label('{$label}'),";
                }

                if (!empty($generatedFields)) {
                    $fields = "[\n" . implode("\n", $generatedFields) . "\n        ]";
                }
                if (!empty($generatedColumns)) {
                    $columns = "[\n" . implode("\n", $generatedColumns) . "\n        ]";
                }
            } else {
                $this->warn("Model {$modelName} not found. Skipping schema generation.");
            }
        }

        $stub = <<<EOT
<?php

namespace App\React\Resources;

use App\React\BaseResource;
use App\Models\\{$modelName};
use App\React\Fields\TextInput;
use App\React\Fields\Textarea;
use App\React\Fields\Select;
use App\React\Fields\Toggle;
use App\React\Columns\TextColumn;

class {$resourceName} extends BaseResource
{
    protected static ?string \$model = {$modelName}::class;
    
    protected static ?string \$navigationIcon = 'LucideFileText';

    public static function form(): array
    {
        return {$fields};
    }

    public static function table(): array
    {
        return {$columns};
    }
}
EOT;

        File::put($path, $stub);
        $this->info("Created Resource: {$path}");
    }

    protected function createController($modelName, $controllerName, $resourceName)
    {
        $path = app_path("Http/Controllers/{$controllerName}.php");

        if (File::exists($path) && !$this->option('force')) {
            $this->error("Controller {$controllerName} already exists!");
            return;
        }

        $stub = <<<EOT
<?php

namespace App\Http\Controllers;

use App\React\Resources\\{$resourceName};

class {$controllerName} extends BaseResourceController
{
    protected string \$resource = {$resourceName}::class;
}
EOT;

        File::put($path, $stub);
        $this->info("Created Controller: {$path}");
    }

    protected function registerRoutes($modelName, $controllerName)
    {
        $slug = Str::slug(Str::plural($modelName));
        $routeContent = "\nRoute::resource('{$slug}', \\App\\Http\\Controllers\\{$controllerName}::class);\n";

        File::append(base_path('routes/web.php'), $routeContent);
        $this->info("Registered Routes for /{$slug}");
    }

    protected function updateSidebar($modelName)
    {
        $path = resource_path('js/components/app-sidebar.tsx');
        $content = File::get($path);

        $plural = Str::plural($modelName);
        $slug = Str::slug($plural);
        $title = Str::headline($plural);

        // Simple check to avoid duplicates
        if (strpos($content, "'{$title}'") !== false) {
            return;
        }

        // Ideally we would use AST but regex/string replacement is safer for this specific file structure
        // Look for mainNavItems array
        $newItem = <<<ITEM
    {
        title: '{$title}',
        href: '/{$slug}',
        icon: LayoutGrid,
    },
ITEM;

        // Insert before the last closing bracket of mainNavItems definition
        // Assuming the array ends with "];"
        $pattern = '/(const mainNavItems: NavItem\[\] = \[)(.*?)(\];)/s';

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "$1$2$newItem\n$3", $content);
            File::put($path, $content);
            $this->info("Updated Sidebar with {$title} menu item.");
        } else {
            $this->warn("Could not find mainNavItems in app-sidebar.tsx. Please add the menu item manually.");
        }
    }

    protected function makeDirectory($path)
    {
        if (!File::isDirectory(dirname($path))) {
            File::makeDirectory(dirname($path), 0755, true);
        }
    }
}
