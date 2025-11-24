<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module 
                            {name : Nama modul}
                            {--level=advanced : Level CRUD (basic/advanced/premium)}
                            {--api : Buat resource API tanpa view}
                            {--force : Timpa file yang sudah ada}';

    protected $description = 'Generate satu modul lengkap (Model, Controller, Migration, Request, Resource, dan View)';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $level = $this->option('level');
        $isApi = $this->option('api');
        $force = $this->option('force');

        $this->showHeader($name, $level, $isApi);

        if (!in_array($level, ['basic', 'advanced', 'premium'])) {
            $this->showError("Level tidak valid. Pilih: basic, advanced, atau premium");
            return 1;
        }

        try {
            $results = [];

            // 1. Model + Migration
            $results['model'] = $this->createModel($name, $level);

            // 2. Controller berdasarkan level
            $results['controller'] = $this->createController($name, $level, $isApi);

            // 3. Request (advanced & premium)
            if (in_array($level, ['advanced', 'premium'])) {
                $results['request'] = $this->createRequest($name, $level);
            }

            // 4. Resource/Collection (advanced & premium)
            if (in_array($level, ['advanced', 'premium'])) {
                $results['resource'] = $this->createResource($name, $level);
            }

            // 5. Service & Repository (premium only)
            if ($level === 'premium') {
                $results['service'] = $this->createService($name);
                $results['repository'] = $this->createRepository($name);
                $results['interface'] = $this->createInterface($name);
            }

            // 6. Views (jika bukan API)
            if (!$isApi) {
                $results['views'] = $this->createViews($name, $level);
            }

            // 7. Routes
            $results['routes'] = $this->createRoutes($name, $isApi, $level);

            // 8. Migration customization
            $results['migration'] = $this->customizeMigration($name, $level);

            $this->showCompletion($results, $name, $level, $isApi);

            return 0;

        } catch (\Exception $e) {
            $this->showError("Gagal membuat modul: " . $e->getMessage());
            return 1;
        }
    }

    private function showHeader($name, $level, $isApi)
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🏗️  MODULE GENERATOR</>                                      <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Generate CRUD module dengan architecture yang scalable</fg=gray>   <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        $this->line("\n<fg=white;options=bold>📋 SPESIFIKASI MODUL:</>");
        $this->line("  <fg=cyan>•</> Nama: <fg=white>{$name}</>");
        $this->line("  <fg=cyan>•</> Level: <fg=" .
            (($level === 'basic') ? 'yellow' : (($level === 'advanced') ? 'green' : 'magenta')) .
            ">" . strtoupper($level) . "</>");
        $this->line("  <fg=cyan>•</> Type: <fg=white>" . ($isApi ? 'API Resource' : 'Web + Views') . "</>");
    }

    private function createModel($name, $level)
    {
        $this->showSpinner("Membuat Model & Migration...");

        $modelCommand = "make:model {$name} -m";
        if ($level === 'premium') {
            $modelCommand .= " --all";
        }

        Artisan::call($modelCommand);
        $this->hideSpinner();

        $this->line("<fg=green>✅</> <fg=cyan>Model:</> <fg=white>{$name}.php</>");
        $this->line("<fg=green>✅</> <fg=cyan>Migration:</> <fg=white>create_" . Str::snake(Str::plural($name)) . "_table.php</>");

        return ['model' => "app/Models/{$name}.php", 'migration' => 'database/migrations/*'];
    }

    private function createController($name, $level, $isApi)
    {
        $this->showSpinner("Membuat Controller...");

        $controllerName = "{$name}Controller";
        $stubPath = $this->getControllerStub($level, $isApi);

        if ($stubPath && File::exists($stubPath)) {
            // Custom controller dengan stub
            $controllerContent = $this->generateFromStub($stubPath, [
                '{{namespace}}' => 'App\Http\Controllers',
                '{{modelNamespace}}' => 'App\Models\\' . $name,
                '{{model}}' => $name,
                '{{modelVariable}}' => Str::camel($name),
                '{{modelPlural}}' => Str::pluralStudly($name),
                '{{modelPluralVariable}}' => Str::camel(Str::plural($name)),
                '{{viewPath}}' => Str::snake($name),
                '{{requestNamespace}}' => 'App\Http\Requests\\' . $name . 'Request',
                '{{resourceNamespace}}' => 'App\Http\Resources\\' . $name . 'Resource',
            ]);

            $controllerPath = app_path("Http/Controllers/{$controllerName}.php");
            File::ensureDirectoryExists(dirname($controllerPath));
            File::put($controllerPath, $controllerContent);

        } else {
            // Fallback ke artisan command
            $controllerCommand = $isApi
                ? "make:controller {$controllerName} --api --model={$name}"
                : "make:controller {$controllerName} --resource --model={$name}";
            Artisan::call($controllerCommand);
        }

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Controller:</> <fg=white>{$controllerName}.php</> <fg=gray>({$level} level)</>");

        return $controllerName;
    }

    private function createRequest($name, $level)
    {
        $this->showSpinner("Membuat Form Request...");

        Artisan::call("make:request {$name}Request");

        // Customize request based on level
        $requestPath = app_path("Http/Requests/{$name}Request.php");
        if (File::exists($requestPath)) {
            $requestContent = File::get($requestPath);

            if ($level === 'premium') {
                // Enhanced validation rules
                $rules = $this->generatePremiumValidationRules($name);
                $requestContent = str_replace(
                    "return [\n            //\n        ];",
                    "return [\n{$rules}\n        ];",
                    $requestContent
                );
            }

            File::put($requestPath, $requestContent);
        }

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Request:</> <fg=white>{$name}Request.php</>");

        return "app/Http/Requests/{$name}Request.php";
    }

    private function createResource($name, $level)
    {
        $this->showSpinner("Membuat Resource...");

        Artisan::call("make:resource {$name}Resource");

        if ($level === 'premium') {
            Artisan::call("make:resource {$name}Collection");
        }

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Resource:</> <fg=white>{$name}Resource.php</>");
        if ($level === 'premium') {
            $this->line("<fg=green>✅</> <fg=cyan>Collection:</> <fg=white>{$name}Collection.php</>");
        }

        return "app/Http/Resources/{$name}Resource.php";
    }

    private function createService($name)
    {
        $this->showSpinner("Membuat Service Layer...");

        $servicePath = app_path("Services/{$name}Service.php");
        File::ensureDirectoryExists(dirname($servicePath));

        $serviceContent = $this->generateFromStub(__DIR__ . '/Stubs/service.stub', [
            '{{namespace}}' => 'App\Services',
            '{{model}}' => $name,
            '{{modelNamespace}}' => 'App\Models\\' . $name,
            '{{repositoryInterfaceNamespace}}' => 'App\Repositories\\' . $name . 'RepositoryInterface',
            '{{modelVariable}}' => Str::camel($name),
            '{{modelPluralVariable}}' => Str::camel(Str::plural($name)),
        ]);

        File::put($servicePath, $serviceContent);
        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Service:</> <fg=white>{$name}Service.php</>");

        return "app/Services/{$name}Service.php";
    }

    private function createRepository($name)
    {
        $this->showSpinner("Membuat Repository Layer...");

        $repositoryPath = app_path("Repositories/{$name}Repository.php");
        $interfacePath = app_path("Repositories/{$name}RepositoryInterface.php");

        File::ensureDirectoryExists(dirname($repositoryPath));

        // Repository Interface
        $interfaceContent = $this->generateFromStub(__DIR__ . '/Stubs/repository-interface.stub', [
            '{{namespace}}' => 'App\Repositories',
            '{{model}}' => $name,
            '{{modelNamespace}}' => 'App\Models\\' . $name,
        ]);
        File::put($interfacePath, $interfaceContent);

        // Repository Implementation
        $repositoryContent = $this->generateFromStub(__DIR__ . '/Stubs/repository.stub', [
            '{{namespace}}' => 'App\Repositories',
            '{{model}}' => $name,
            '{{modelNamespace}}' => 'App\Models\\' . $name,
            '{{interface}}' => $name . 'RepositoryInterface',
            '{{modelVariable}}' => Str::camel($name),
            '{{modelPluralVariable}}' => Str::camel(Str::plural($name)),
        ]);
        File::put($repositoryPath, $repositoryContent);

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Repository:</> <fg=white>{$name}Repository.php</>");
        $this->line("<fg=green>✅</> <fg=cyan>Interface:</> <fg=white>{$name}RepositoryInterface.php</>");

        return [
            'repository' => "app/Repositories/{$name}Repository.php",
            'interface' => "app/Repositories/{$name}RepositoryInterface.php"
        ];
    }

    private function createInterface($name)
    {
        // Interface sudah dibuat di createRepository
        return "app/Repositories/{$name}RepositoryInterface.php";
    }

    private function createViews($name, $level)
    {
        $this->showSpinner("Membuat Views...");

        $viewDir = resource_path("views/" . Str::snake($name));
        File::ensureDirectoryExists($viewDir);

        $views = ['index', 'create', 'edit', 'show'];
        foreach ($views as $view) {
            $viewFile = "{$viewDir}/{$view}.blade.php";
            $viewContent = $this->generateViewContent($name, $view, $level);
            File::put($viewFile, $viewContent);
        }

        // Layout component untuk premium
        if ($level === 'premium') {
            $componentDir = resource_path("views/components/{$name}");
            File::ensureDirectoryExists($componentDir);
            File::put("{$componentDir}/form.blade.php", $this->generateFormComponent($name));
        }

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Views:</> <fg=white>resources/views/" . Str::snake($name) . "/</>");

        return $viewDir;
    }

    private function createRoutes($name, $isApi, $level)
    {
        $this->showSpinner("Menambahkan Routes...");

        $routeName = Str::kebab(Str::plural($name));
        $controller = "{$name}Controller";

        if ($isApi) {
            $routeFile = base_path('routes/api.php');
            $routeContent = "Route::apiResource('{$routeName}', \\App\\Http\\Controllers\\{$controller}::class);";
        } else {
            $routeFile = base_path('routes/web.php');
            $routeContent = "Route::resource('{$routeName}', \\App\\Http\\Controllers\\{$controller}::class);";
        }

        // Tambahkan route ke file
        File::append($routeFile, "\n{$routeContent}\n");

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Routes:</> <fg=white>{$routeName}</> → <fg=gray>{$controller}</>");

        return $routeContent;
    }

    private function customizeMigration($name, $level)
    {
        // Find the latest migration file
        $migrationFiles = File::files(database_path('migrations'));
        $latestMigration = null;

        foreach ($migrationFiles as $file) {
            if (str_contains($file->getFilename(), 'create_' . Str::snake(Str::plural($name)) . '_table')) {
                $latestMigration = $file->getPathname();
                break;
            }
        }

        if ($latestMigration && $level === 'premium') {
            $migrationContent = File::get($latestMigration);
            // Add premium fields (timestamps, soft deletes, etc.)
            if (!str_contains($migrationContent, '$table->timestamps();')) {
                $migrationContent = str_replace(
                    '$table->id();',
                    '$table->id();' . "\n            " . '$table->timestamps();',
                    $migrationContent
                );
            }
            File::put($latestMigration, $migrationContent);
        }

        return $latestMigration;
    }

    private function getControllerStub($level, $isApi)
    {
        $stubName = $isApi ? 'api-controller' : 'web-controller';
        $stubLevel = $level === 'premium' ? 'premium' : ($level === 'advanced' ? 'advanced' : 'basic');

        return __DIR__ . "/Stubs/controllers/{$stubLevel}-{$stubName}.stub";
    }

    private function generateFromStub($stubPath, $replacements)
    {
        if (!File::exists($stubPath)) {
            // Fallback content jika stub tidak ada
            return "<?php\n\n// Auto-generated module file\n// Replacements: " . implode(', ', array_keys($replacements));
        }

        $content = File::get($stubPath);
        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    private function generatePremiumValidationRules($name)
    {
        $rules = [
            'name' => "'required|string|max:255'",
            'email' => "'required|email|unique:" . Str::snake(Str::plural($name)) . ",email'",
            'description' => "'nullable|string'",
            'status' => "'required|in:active,inactive'",
        ];

        $rulesString = '';
        foreach ($rules as $field => $rule) {
            $rulesString .= "            '{$field}' => {$rule},\n";
        }

        return $rulesString;
    }

    private function generateViewContent($name, $view, $level)
    {
        $viewTitle = ucfirst($view) . ' ' . $name;

        if ($level === 'premium') {
            return <<<HTML
@extends('layouts.app')

@section('title', '{$viewTitle}')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{$viewTitle}</h3>
                        <div class="card-tools">
                            @if('{$view}' === 'index')
                                <a href="{{ route('" . Str::kebab(Str::plural($name)) . ".create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create New
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- {$view} content for {$name} -->
                        <p>Auto-generated {$level} level view for {$name} module.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
HTML;
        }

        return "<h1>{$viewTitle}</h1>\n<p>Auto-generated view for {$name} module.</p>";
    }

    private function generateFormComponent($name)
    {
        return <<<HTML
<div class="form-group">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', \${$name}->name ?? '') }}">
    @error('name')
        <span class="text-danger">{{ \$message }}</span>
    @enderror
</div>
HTML;
    }

    private function showCompletion($results, $name, $level, $isApi)
    {
        $totalFiles = count(array_filter($results, function ($item) {
            return $item !== null;
        }));

        $this->newLine();
        $this->line("<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ MODULE GENERATION COMPLETE</>" . str_repeat(' ', 24) . "<fg=blue>║</>");
        $this->line("<fg=blue>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=blue>║</> <fg=white>Modul:</> <fg=cyan>{$name}</>" . str_repeat(' ', 44 - strlen($name)) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=white>Level:</> <fg=" .
            (($level === 'basic') ? 'yellow' : (($level === 'advanced') ? 'green' : 'magenta')) .
            ">" . strtoupper($level) . "</>" . str_repeat(' ', 41 - strlen($level)) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=white>Files Created:</> <fg=cyan>{$totalFiles}</>" . str_repeat(' ', 33) . "<fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        $this->newLine();
        $this->line("<fg=white;options=bold>📁 FILE STRUCTURE:</>");

        $structure = [
            'Models' => ["{$name}.php"],
            'Controllers' => ["{$name}Controller.php"],
        ];

        if (in_array($level, ['advanced', 'premium'])) {
            $structure['Requests'] = ["{$name}Request.php"];
            $structure['Resources'] = ["{$name}Resource.php"];
            if ($level === 'premium') {
                $structure['Resources'][] = "{$name}Collection.php";
            }
        }

        if ($level === 'premium') {
            $structure['Services'] = ["{$name}Service.php"];
            $structure['Repositories'] = ["{$name}Repository.php", "{$name}RepositoryInterface.php"];
        }

        if (!$isApi) {
            $structure['Views'] = [Str::snake($name) . "/*.blade.php"];
        }

        foreach ($structure as $folder => $files) {
            $this->line("  <fg=cyan>📁 {$folder}/</>");
            foreach ($files as $file) {
                $this->line("    <fg=gray>📄 {$file}</>");
            }
        }

        $this->newLine();
        $this->line("<fg=gray>💡 Next Steps:</>");
        $routeName = Str::kebab(Str::plural($name));
        $this->line("  <fg=cyan>1.</> Customize migration: <fg=gray>database/migrations/*_{$routeName}_table.php</>");
        $this->line("  <fg=cyan>2.</> Run migration: <fg=gray>php artisan migrate</>");
        $this->line("  <fg=cyan>3.</> Access module: <fg=gray>" . ($isApi ? "/api/{$routeName}" : "/{$routeName}") . "</>");

        $this->newLine();
        $this->line("<fg=gray>🚀 Quick Commands:</>");
        $this->line("  <fg=cyan>php artisan make:module {$name} --level=basic</>     <fg=gray># Basic CRUD</>");
        $this->line("  <fg=cyan>php artisan make:module {$name} --level=advanced</>  <fg=gray># + Request & Resource</>");
        $this->line("  <fg=cyan>php artisan make:module {$name} --level=premium</>   <fg=gray># + Service & Repository</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ MODULE GENERATION FAILED</>" . str_repeat(' ', 29) . "<fg=red>║</>");
        $this->line("<fg=red>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=red>║</> <fg=white>{$message}</>" . str_repeat(' ', 54 - strlen(strip_tags($message))) . "<fg=red>║</>");
        $this->line("<fg=red>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showSpinner($message)
    {
        $spinner = $this->spinnerChars[$this->spinnerIndex];
        $this->spinnerIndex = ($this->spinnerIndex + 1) % count($this->spinnerChars);

        $this->output->write("\r<fg=yellow>{$spinner}</> <fg=cyan>{$message}</>");
    }

    private function hideSpinner()
    {
        $this->output->write("\r\033[K"); // Clear line
    }
}