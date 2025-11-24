<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DeleteModuleCommand extends Command
{
    protected $signature = 'delete:module 
                            {name : Nama modul yang akan dihapus}
                            {--force : Skip konfirmasi penghapusan}
                            {--dry-run : Tampilkan file yang akan dihapus tanpa eksekusi}
                            {--keep-migration : Jangan hapus file migration}';

    protected $description = 'Hapus seluruh file modul (Model, Controller, Request, Resource, View, Service, Repository dan route) yang dibuat oleh make:module';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;
    private $deletedFiles = [];
    private $totalSize = 0;

    public function handle()
    {
        $name = Str::studly($this->argument('name'));
        $dryRun = $this->option('dry-run');
        $keepMigration = $this->option('keep-migration');

        $this->showHeader($name, $dryRun);

        if (!$dryRun && !$this->option('force')) {
            if (!$this->confirmWithStyle("Yakin ingin menghapus SEMUA file modul {$name}?")) {
                $this->showCancellation();
                return 0;
            }
        }

        try {
            $filesToDelete = $this->scanModuleFiles($name);

            if ($dryRun) {
                return $this->showDryRun($filesToDelete, $name);
            }

            $results = $this->deleteModuleFiles($filesToDelete, $name, $keepMigration);
            $this->showCompletion($results, $name);

            return 0;

        } catch (\Exception $e) {
            $this->showError("Gagal menghapus modul: " . $e->getMessage());
            return 1;
        }
    }

    private function showHeader($name, $dryRun)
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=red;options=bold>🗑️  MODULE DESTRUCTOR</>                                    <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Hapus seluruh file modul yang dibuat oleh make:module</fg=gray>    <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        $mode = $dryRun ? "<fg=yellow>DRY RUN</>" : "<fg=red>DESTRUCTIVE</>";
        $this->line("\n<fg=white;options=bold>📋 INFORMASI PENGHAPUSAN:</>");
        $this->line("  <fg=cyan>•</> Modul: <fg=white>{$name}</>");
        $this->line("  <fg=cyan>•</> Mode: {$mode}");
        $this->line("  <fg=cyan>•</> Scope: <fg=red>Semua file terkait modul</>");
    }

    private function scanModuleFiles($name)
    {
        $snake = Str::snake($name);
        $plural = Str::pluralStudly($name);
        $files = [];

        $this->showSpinner("Scanning file modul...");

        // 1. Model
        $files[] = app_path("Models/{$name}.php");

        // 2. Controller
        $files[] = app_path("Http/Controllers/{$name}Controller.php");

        // 3. Request
        $files[] = app_path("Http/Requests/{$name}Request.php");

        // 4. Resource & Collection
        $files[] = app_path("Http/Resources/{$name}Resource.php");
        $files[] = app_path("Http/Resources/{$name}Collection.php");

        // 5. Service (Premium Level)
        $files[] = app_path("Services/{$name}Service.php");

        // 6. Repository & Interface (Premium Level)
        $files[] = app_path("Repositories/{$name}Repository.php");
        $files[] = app_path("Repositories/{$name}RepositoryInterface.php");

        // 7. Views
        $viewDir = resource_path("views/{$snake}");
        if (File::exists($viewDir)) {
            $viewFiles = File::allFiles($viewDir);
            foreach ($viewFiles as $file) {
                $files[] = $file->getPathname();
            }
            $files[] = $viewDir; // Directory itself
        }

        // 8. View Components (Premium Level)
        $componentDir = resource_path("views/components/{$name}");
        if (File::exists($componentDir)) {
            $componentFiles = File::allFiles($componentDir);
            foreach ($componentFiles as $file) {
                $files[] = $file->getPathname();
            }
            $files[] = $componentDir;
        }

        // 9. Migration (unless kept)
        $migrationPattern = '*_create_' . Str::snake($plural) . '_table.php';
        $migrations = File::glob(database_path("migrations/{$migrationPattern}"));
        $files = array_merge($files, $migrations);

        // Also check for other migration patterns
        $altMigrationPattern = '*_create_' . Str::snake($name) . '_table.php';
        $altMigrations = File::glob(database_path("migrations/{$altMigrationPattern}"));
        $files = array_merge($files, $altMigrations);

        $this->hideSpinner();

        // Filter hanya file yang benar-benar ada
        $existingFiles = array_filter($files, function ($file) {
            return File::exists($file) || (is_string($file) && File::isDirectory($file));
        });

        return array_values($existingFiles);
    }

    private function deleteModuleFiles($files, $name, $keepMigration)
    {
        $snake = Str::snake($name);
        $plural = Str::pluralStudly($name);

        $results = [
            'deleted' => [],
            'skipped' => [],
            'errors' => []
        ];

        $this->newLine();
        $this->line("<fg=white;options=bold>🗑️  PROSES PENGHAPUSAN:</>");

        foreach ($files as $file) {
            $relativePath = str_replace(base_path() . '/', '', $file);

            // Skip migration jika diminta
            if ($keepMigration && str_contains($file, 'migrations')) {
                $results['skipped'][] = $relativePath;
                $this->line("<fg=yellow>⏭️</> <fg=cyan>Migration:</> <fg=gray>{$relativePath}</> <fg=yellow>(dipertahankan)</>");
                continue;
            }

            $this->showSpinner("Menghapus {$relativePath}...");

            try {
                if (File::isDirectory($file)) {
                    // Hapus directory
                    if (File::deleteDirectory($file)) {
                        $this->hideSpinner();
                        $this->line("<fg=red>🗂️</> <fg=cyan>Directory:</> <fg=white>{$relativePath}</>");
                        $results['deleted'][] = $relativePath;
                    }
                } else {
                    // Hapus file
                    $fileSize = File::exists($file) ? File::size($file) : 0;
                    if (File::delete($file)) {
                        $this->hideSpinner();
                        $fileIcon = $this->getFileIcon($relativePath);
                        $sizeInfo = $fileSize > 0 ? " <fg=gray>(" . $this->formatBytes($fileSize) . ")</>" : "";
                        $this->line("<fg=red>{$fileIcon}</> <fg=cyan>" . $this->getFileType($relativePath) . ":</> <fg=white>{$relativePath}</>{$sizeInfo}");
                        $results['deleted'][] = $relativePath;
                        $this->totalSize += $fileSize;
                    }
                }
            } catch (\Exception $e) {
                $this->hideSpinner();
                $this->line("<fg=red>❌</> <fg=cyan>Error:</> <fg=white>{$relativePath}</> <fg=red>- {$e->getMessage()}</>");
                $results['errors'][] = $relativePath;
            }
        }

        // Hapus route dari file route
        $routeResults = $this->removeRoutes($name);
        $results['routes'] = $routeResults;

        return $results;
    }

    private function removeRoutes($name)
    {
        $plural = Str::pluralStudly($name);
        $routeName = Str::kebab($plural);
        $routeFiles = [
            'web' => base_path('routes/web.php'),
            'api' => base_path('routes/api.php')
        ];

        $results = [];

        foreach ($routeFiles as $type => $routeFile) {
            if (File::exists($routeFile)) {
                $content = File::get($routeFile);
                $originalLines = count(explode("\n", $content));

                // Pattern untuk berbagai jenis route
                $patterns = [
                    "/Route::resource\\(['\"]{$routeName}['\"].*?;\n?/m",
                    "/Route::apiResource\\(['\"]{$routeName}['\"].*?;\n?/m",
                    "/Route::get\\(['\"]{$routeName}.*?;\n?/m",
                    "/Route::post\\(['\"]{$routeName}.*?;\n?/m",
                    "/Route::put\\(['\"]{$routeName}.*?;\n?/m",
                    "/Route::delete\\(['\"]{$routeName}.*?;\n?/m",
                ];

                $newContent = $content;
                foreach ($patterns as $pattern) {
                    $newContent = preg_replace($pattern, '', $newContent);
                }

                // Hapus baris kosong berlebihan
                $newContent = preg_replace("/\n{3,}/", "\n\n", $newContent);

                if ($newContent !== $content) {
                    File::put($routeFile, trim($newContent) . "\n");
                    $newLines = count(explode("\n", $newContent));
                    $removedLines = $originalLines - $newLines;

                    $results[$type] = [
                        'removed' => true,
                        'lines_removed' => $removedLines,
                        'route_name' => $routeName
                    ];

                    $this->line("<fg=red>🛣️</> <fg=cyan>Routes:</> <fg=white>{$type}.php</> <fg=gray>({$removedLines} lines removed)</>");
                }
            }
        }

        return $results;
    }

    private function showDryRun($files, $name)
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>🔍 DRY RUN - FILE YANG AKAN DIHAPUS</>" . str_repeat(' ', 19) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╠══════════════════════════════════════════════════════════════╣</>");

        $totalSize = 0;
        foreach ($files as $file) {
            $relativePath = str_replace(base_path() . '/', '', $file);
            $fileSize = File::exists($file) ? File::size($file) : 0;
            $totalSize += $fileSize;

            $fileIcon = File::isDirectory($file) ? '🗂️' : $this->getFileIcon($relativePath);
            $sizeInfo = $fileSize > 0 ? " <fg=gray>(" . $this->formatBytes($fileSize) . ")</>" : "";

            $this->line("<fg=yellow>║</> {$fileIcon} <fg=white>{$relativePath}</>{$sizeInfo}" .
                str_repeat(' ', 55 - strlen($relativePath) - strlen($sizeInfo)) . "<fg=yellow>║</>");
        }

        $this->line("<fg=yellow>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=yellow>║</> <fg=white>Total: " . count($files) . " files</> <fg=gray>(" . $this->formatBytes($totalSize) . ")</>" .
            str_repeat(' ', 30) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");

        $this->newLine();
        $this->line("<fg=gray>💡 Untuk benar-benar menghapus, jalankan tanpa --dry-run</>");

        return 0;
    }

    private function showCompletion($results, $name)
    {
        $deletedCount = count($results['deleted'] ?? []);
        $skippedCount = count($results['skipped'] ?? []);
        $errorCount = count($results['errors'] ?? []);
        $routeCount = count(array_filter($results['routes'] ?? [], fn($r) => $r['removed']));

        $this->newLine();
        $this->line("<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ MODULE DELETION COMPLETE</>" . str_repeat(' ', 29) . "<fg=blue>║</>");
        $this->line("<fg=blue>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=blue>║</> <fg=white>Ringkasan:</>" . str_repeat(' ', 45) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=red>🗑️ {$deletedCount} dihapus</>  " .
            "<fg=yellow>⏭️ {$skippedCount} dilewati</>  " .
            "<fg=red>❌ {$errorCount} error</>" .
            str_repeat(' ', 20 - (strlen($deletedCount) + strlen($skippedCount) + strlen($errorCount))) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=cyan>Routes:</> <fg=white>{$routeCount} file routes dibersihkan</>" . str_repeat(' ', 20) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=cyan>Space freed:</> <fg=white>" . $this->formatBytes($this->totalSize) . "</>" . str_repeat(' ', 30) . "<fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        if ($errorCount > 0) {
            $this->newLine();
            $this->line("<fg=yellow>⚠️  Beberapa file gagal dihapus. Mungkin sedang digunakan atau tidak ada izin.</>");
        }

        $this->newLine();
        $this->line("<fg=gray>💡 Jangan lupa untuk:</>");
        $this->line("  <fg=cyan>1.</> Hapus manual dependency di Composer jika ada");
        $this->line("  <fg=cyan>2.</> Rollback migration jika perlu: <fg=gray>php artisan migrate:rollback</>");
        $this->line("  <fg=cyan>3.</> Clear cache: <fg=gray>php artisan optimize:clear</>");
    }

    private function showCancellation()
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>⏹️  PENGHAPUSAN DIBATALKAN</>" . str_repeat(' ', 30) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Tidak ada file yang dihapus.</fg=gray>" . str_repeat(' ', 28) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ PENGHAPUSAN GAGAL</>" . str_repeat(' ', 37) . "<fg=red>║</>");
        $this->line("<fg=red>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=red>║</> <fg=white>{$message}</>" . str_repeat(' ', 54 - strlen(strip_tags($message))) . "<fg=red>║</>");
        $this->line("<fg=red>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function getFileIcon($path)
    {
        return match (true) {
            str_contains($path, 'Controller') => '🎮',
            str_contains($path, 'Model') => '🏛️',
            str_contains($path, 'Request') => '📋',
            str_contains($path, 'Resource') => '📦',
            str_contains($path, 'Service') => '⚙️',
            str_contains($path, 'Repository') => '💾',
            str_contains($path, 'migrations') => '📊',
            str_contains($path, 'views/') => '🎨',
            str_contains($path, '.blade.php') => '🔹',
            default => '📄'
        };
    }

    private function getFileType($path)
    {
        return match (true) {
            str_contains($path, 'Controller') => 'Controller',
            str_contains($path, 'Model') => 'Model',
            str_contains($path, 'Request') => 'Request',
            str_contains($path, 'Resource') => 'Resource',
            str_contains($path, 'Service') => 'Service',
            str_contains($path, 'Repository') => 'Repository',
            str_contains($path, 'migrations') => 'Migration',
            str_contains($path, 'views/') && !str_contains($path, '.') => 'View Dir',
            str_contains($path, '.blade.php') => 'View',
            default => 'File'
        };
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    private function confirmWithStyle($question)
    {
        return $this->confirm("<fg=red>❓ {$question}</>", false);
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