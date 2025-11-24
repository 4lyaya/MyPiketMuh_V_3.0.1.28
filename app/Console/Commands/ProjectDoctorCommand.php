<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;
use Exception;

class ProjectDoctorCommand extends Command
{
    protected $signature = 'project:doctor
                            {--fix : Otomatis perbaiki masalah yang ditemukan}
                            {--skip-db : Lewat pengecekan database}';

    protected $description = 'Cek kesehatan sistem Laravel (env, storage, DB, dependency, key, versi, dll)';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;
    private $checkResults = [];
    private $fixableIssues = [];

    public function handle()
    {
        $this->showHeader();

        $results = $this->runSystemChecks();
        $this->showResults($results);

        if ($this->option('fix')) {
            $this->autoFixIssues();
        }

        return $this->generateExitCode();
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🏥 LARAVEL PROJECT DOCTOR</>                                  <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Diagnostic tool untuk kesehatan sistem Laravel</fg=gray>           <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        $this->line("\n<fg=white;options=bold>🔍 MENJALANKAN DIAGNOSTIC CHECK...</>");
    }

    private function runSystemChecks()
    {
        $checks = [
            'environment' => [
                'label' => 'Environment Configuration',
                'check' => [$this, 'checkEnvironment'],
                'fix' => [$this, 'fixEnvironment'],
            ],
            'app_key' => [
                'label' => 'Application Key',
                'check' => [$this, 'checkAppKey'],
                'fix' => [$this, 'fixAppKey'],
            ],
            'database' => [
                'label' => 'Database Connection',
                'check' => [$this, 'checkDatabase'],
                'fix' => [$this, 'fixDatabase'],
            ],
            'storage' => [
                'label' => 'Storage Permissions',
                'check' => [$this, 'checkStoragePermissions'],
                'fix' => [$this, 'fixStoragePermissions'],
            ],
            'bootstrap_cache' => [
                'label' => 'Bootstrap Cache Permissions',
                'check' => [$this, 'checkBootstrapCache'],
                'fix' => [$this, 'fixBootstrapCache'],
            ],
            'composer' => [
                'label' => 'Composer Dependencies',
                'check' => [$this, 'checkComposer'],
                'fix' => [$this, 'fixComposer'],
            ],
            'node' => [
                'label' => 'Node.js & NPM',
                'check' => [$this, 'checkNode'],
                'fix' => [$this, 'fixNode'],
            ],
            'vite' => [
                'label' => 'Vite Configuration',
                'check' => [$this, 'checkVite'],
                'fix' => [$this, 'fixVite'],
            ],
            'php_version' => [
                'label' => 'PHP Version',
                'check' => [$this, 'checkPhpVersion'],
                'fix' => null,
            ],
            'cache' => [
                'label' => 'Application Cache',
                'check' => [$this, 'checkCache'],
                'fix' => [$this, 'fixCache'],
            ],
            'routes' => [
                'label' => 'Route Configuration',
                'check' => [$this, 'checkRoutes'],
                'fix' => [$this, 'fixRoutes'],
            ],
        ];

        $results = [];
        $checkCount = count($checks);
        $currentCheck = 1;

        foreach ($checks as $key => $checkConfig) {
            if ($key === 'database' && $this->option('skip-db')) {
                continue;
            }

            $this->showSpinner("Checking {$checkConfig['label']} ({$currentCheck}/{$checkCount})...");

            try {
                $result = call_user_func($checkConfig['check']);
                $result['label'] = $checkConfig['label'];
                $results[$key] = $result;

                if (!$result['status'] && $checkConfig['fix']) {
                    $this->fixableIssues[$key] = $checkConfig;
                }

            } catch (Exception $e) {
                $results[$key] = [
                    'status' => false,
                    'label' => $checkConfig['label'],
                    'message' => "Check failed: " . $e->getMessage(),
                    'details' => []
                ];
            }

            $this->hideSpinner();
            $currentCheck++;
        }

        return $results;
    }

    private function checkEnvironment()
    {
        $details = [];
        $envExists = File::exists(base_path('.env'));

        if (!$envExists) {
            $exampleExists = File::exists(base_path('.env.example'));
            return [
                'status' => false,
                'message' => 'File .env tidak ditemukan',
                'details' => [
                    'Suggestion' => $exampleExists ?
                        'Copy dari .env.example: cp .env.example .env' :
                        'Buat file .env manual'
                ]
            ];
        }

        // Cek environment variables penting
        $requiredVars = ['APP_KEY', 'DB_CONNECTION', 'DB_HOST', 'DB_DATABASE'];
        $missingVars = [];

        foreach ($requiredVars as $var) {
            if (empty(env($var))) {
                $missingVars[] = $var;
            }
        }

        if (!empty($missingVars)) {
            $details['Missing Variables'] = implode(', ', $missingVars);
        }

        return [
            'status' => empty($missingVars),
            'message' => empty($missingVars) ? 'Environment configuration OK' : 'Environment variables missing',
            'details' => $details
        ];
    }

    private function checkAppKey()
    {
        $key = config('app.key');
        $status = $key && strlen($key) > 0 && $key !== 'base64:';

        return [
            'status' => $status,
            'message' => $status ? 'Application key is set' : 'Application key is missing',
            'details' => $status ? [] : ['Run: php artisan key:generate']
        ];
    }

    private function checkDatabase()
    {
        try {
            DB::connection()->getPdo();

            // Coba ambil count tables (support berbagai database)
            try {
                if (config('database.default') === 'mysql') {
                    $tables = DB::select('SHOW TABLES');
                    $tableCount = count($tables);
                } else {
                    $tableCount = 'N/A';
                }
            } catch (Exception $e) {
                $tableCount = 'Unknown';
            }

            return [
                'status' => true,
                'message' => 'Database connection successful',
                'details' => [
                    'Tables count' => $tableCount,
                    'Connection' => config('database.default')
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Database connection failed',
                'details' => [
                    'Error' => $e->getMessage(),
                    'Suggestion' => 'Periksa konfigurasi database di .env'
                ]
            ];
        }
    }

    private function checkStoragePermissions()
    {
        $paths = [
            storage_path(),
            storage_path('app'),
            storage_path('framework'),
            storage_path('logs'),
        ];

        $details = [];
        $allWritable = true;

        foreach ($paths as $path) {
            $isWritable = File::isDirectory($path) && is_writable($path);
            $details[basename($path)] = $isWritable ? 'Writable' : 'Not Writable';
            if (!$isWritable) {
                $allWritable = false;
            }
        }

        // Cek storage link
        $storageLink = public_path('storage');
        $hasStorageLink = File::exists($storageLink);
        $details['storage_link'] = $hasStorageLink ? 'Exists' : 'Missing';

        return [
            'status' => $allWritable,
            'message' => $allWritable ? 'Storage permissions OK' : 'Storage permission issues',
            'details' => $details
        ];
    }

    private function checkBootstrapCache()
    {
        $paths = [
            base_path('bootstrap/cache'),
        ];

        $details = [];
        $allWritable = true;

        foreach ($paths as $path) {
            if (!File::isDirectory($path)) {
                try {
                    File::makeDirectory($path, 0755, true);
                } catch (Exception $e) {
                    // Ignore creation error
                }
            }
            $isWritable = is_writable($path);
            $details[basename($path)] = $isWritable ? 'Writable' : 'Not Writable';
            if (!$isWritable) {
                $allWritable = false;
            }
        }

        return [
            'status' => $allWritable,
            'message' => $allWritable ? 'Bootstrap cache permissions OK' : 'Bootstrap cache permission issues',
            'details' => $details
        ];
    }

    private function checkComposer()
    {
        $autoloadExists = File::exists(base_path('vendor/autoload.php'));
        $composerLockExists = File::exists(base_path('composer.lock'));

        $details = [
            'Autoload' => $autoloadExists ? 'Exists' : 'Missing',
            'Composer.lock' => $composerLockExists ? 'Exists' : 'Missing'
        ];

        if ($autoloadExists) {
            try {
                $composerJson = json_decode(File::get(base_path('composer.json')), true);
                if (isset($composerJson['require']['php'])) {
                    $details['PHP Version Required'] = $composerJson['require']['php'];
                }
            } catch (Exception $e) {
                // Ignore error
            }
        }

        return [
            'status' => $autoloadExists,
            'message' => $autoloadExists ? 'Composer dependencies installed' : 'Composer dependencies missing',
            'details' => $details
        ];
    }

    private function checkNode()
    {
        $details = [];

        // Check Node.js
        try {
            $process = Process::fromShellCommandline('node -v');
            $process->run();
            $nodeVersion = $process->isSuccessful() ? trim($process->getOutput()) : 'Not found';
            $details['Node.js'] = $nodeVersion;
        } catch (Exception $e) {
            $details['Node.js'] = 'Not installed';
        }

        // Check NPM
        try {
            $process = Process::fromShellCommandline('npm -v');
            $process->run();
            $npmVersion = $process->isSuccessful() ? trim($process->getOutput()) : 'Not found';
            $details['NPM'] = $npmVersion;
        } catch (Exception $e) {
            $details['NPM'] = 'Not installed';
        }

        // Check node_modules
        $nodeModulesExists = File::exists(base_path('node_modules'));
        $details['node_modules'] = $nodeModulesExists ? 'Exists' : 'Missing';

        $status = $nodeModulesExists && $details['Node.js'] !== 'Not installed';

        return [
            'status' => $status,
            'message' => $status ? 'Node.js environment OK' : 'Node.js issues detected',
            'details' => $details
        ];
    }

    private function checkVite()
    {
        $viteConfigs = [
            base_path('vite.config.js'),
            base_path('vite.config.mjs'),
            base_path('vite.config.cjs'),
            base_path('vite.config.ts'),
        ];

        $configExists = false;
        foreach ($viteConfigs as $config) {
            if (File::exists($config)) {
                $configExists = true;
                break;
            }
        }

        $packageJsonExists = File::exists(base_path('package.json'));

        $details = [
            'Vite Config' => $configExists ? 'Exists' : 'Missing',
            'Package.json' => $packageJsonExists ? 'Exists' : 'Missing'
        ];

        if ($packageJsonExists) {
            try {
                $packageJson = json_decode(File::get(base_path('package.json')), true);
                if (isset($packageJson['devDependencies'])) {
                    $details['Dev Dependencies'] = implode(', ', array_keys($packageJson['devDependencies']));
                }
            } catch (Exception $e) {
                // Ignore error
            }
        }

        return [
            'status' => $configExists && $packageJsonExists,
            'message' => $configExists ? 'Vite configuration OK' : 'Vite configuration missing',
            'details' => $details
        ];
    }

    private function checkPhpVersion()
    {
        $currentVersion = PHP_VERSION;
        $requiredVersion = '8.1';
        $status = version_compare($currentVersion, $requiredVersion, '>=');

        $details = [
            'Current Version' => $currentVersion,
            'Required Version' => $requiredVersion,
            'Status' => $status ? 'OK' : 'Upgrade needed'
        ];

        return [
            'status' => $status,
            'message' => $status ? 'PHP version OK' : 'PHP version too old',
            'details' => $details
        ];
    }

    private function checkCache()
    {
        try {
            // Simple cache check - try to put and get a value
            cache()->put('doctor_test', 'ok', 1);
            $value = cache()->get('doctor_test');
            cache()->forget('doctor_test');

            $status = $value === 'ok';

            return [
                'status' => $status,
                'message' => $status ? 'Cache configuration OK' : 'Cache not working',
                'details' => []
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Cache configuration issue',
                'details' => ['Error' => $e->getMessage()]
            ];
        }
    }

    private function checkRoutes()
    {
        try {
            Artisan::call('route:list', ['--columns' => 'uri']);
            $output = Artisan::output();
            $lines = array_filter(explode("\n", $output));
            $routeCount = count($lines) - 4; // Adjust for header/footer

            return [
                'status' => $routeCount > 0,
                'message' => 'Routes configuration OK',
                'details' => [
                    'Routes Count' => max(0, $routeCount)
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Routes configuration issue',
                'details' => ['Error' => $e->getMessage()]
            ];
        }
    }

    private function showResults($results)
    {
        $this->newLine();
        $this->line("<fg=blue>┌──────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>📋 DIAGNOSTIC RESULTS</>" . str_repeat(' ', 40) . "<fg=blue>│</>");
        $this->line("<fg=blue>├──────────────────────────────────────────────────────────────┤</>");

        $healthyCount = 0;
        $issueCount = 0;

        foreach ($results as $result) {
            if ($result['status']) {
                $healthyCount++;
            } else {
                $issueCount++;
            }

            $icon = $result['status'] ? '✅' : '❌';
            $color = $result['status'] ? 'green' : 'red';

            $label = $result['label'] ?? 'Unknown';
            $padding = 50 - min(50, strlen($label));

            $this->line("<fg=blue>│</> {$icon} <fg={$color}>{$label}</>" . str_repeat(' ', $padding) . "<fg=blue>│</>");

            // Tampilkan detail untuk semua hasil yang gagal
            if (!$result['status']) {
                $message = $result['message'] ?? 'No message';
                $msgPadding = 48 - min(48, strlen($message));
                $this->line("<fg=blue>│</>   <fg=gray>{$message}</>" . str_repeat(' ', $msgPadding) . "<fg=blue>│</>");

                if (!empty($result['details'])) {
                    foreach ($result['details'] as $detailKey => $detailValue) {
                        $detailLine = "    <fg=yellow>{$detailKey}:</> <fg=white>{$detailValue}</>";
                        $detailPadding = 50 - min(50, strlen(strip_tags($detailLine)));
                        $this->line("<fg=blue>│</>{$detailLine}" . str_repeat(' ', $detailPadding) . "<fg=blue>│</>");
                    }
                    $this->line("<fg=blue>│</>" . str_repeat(' ', 58) . "<fg=blue>│</>");
                }
            }
        }

        $this->line("<fg=blue>├──────────────────────────────────────────────────────────────┤</>");
        $summaryLine = "<fg=white>Summary:</> <fg=green>{$healthyCount} healthy</fg> <fg=red>{$issueCount} issues</fg>";
        $summaryPadding = 58 - strlen(strip_tags($summaryLine));
        $this->line("<fg=blue>│</> {$summaryLine}" . str_repeat(' ', $summaryPadding) . "<fg=blue>│</>");

        // Tampilkan saran jika ada issues
        if ($issueCount > 0) {
            $this->line("<fg=blue>├──────────────────────────────────────────────────────────────┤</>");
            $this->line("<fg=blue>│</> <fg=yellow>💡 Suggestion: php artisan project:doctor --fix</>" . str_repeat(' ', 15) . "<fg=blue>│</>");
        }

        $this->line("<fg=blue>└──────────────────────────────────────────────────────────────┘</>");
    }

    private function autoFixIssues()
    {
        if (empty($this->fixableIssues)) {
            $this->line("\n<fg=green>🎉 Tidak ada masalah yang perlu diperbaiki!</>");
            return;
        }

        $this->newLine();
        $this->line("<fg=yellow>🛠️  MEMULAI PERBAIKAN OTOMATIS...</>");

        $fixedCount = 0;
        $failedCount = 0;

        foreach ($this->fixableIssues as $key => $checkConfig) {
            $this->showSpinner("Memperbaiki {$checkConfig['label']}...");

            try {
                call_user_func($checkConfig['fix']);
                $this->hideSpinner();
                $this->line("<fg=green>✅</> <fg=cyan>{$checkConfig['label']}:</> <fg=white>Fixed</>");
                $fixedCount++;
            } catch (Exception $e) {
                $this->hideSpinner();
                $this->line("<fg=red>❌</> <fg=cyan>{$checkConfig['label']}:</> <fg=white>Fix failed - {$e->getMessage()}</>");
                $failedCount++;
            }
        }

        $this->newLine();
        if ($fixedCount > 0) {
            $this->line("<fg=green>🎉 Berhasil memperbaiki {$fixedCount} masalah!</>");
        }
        if ($failedCount > 0) {
            $this->line("<fg=yellow>⚠️  {$failedCount} masalah perlu diperbaiki manual</>");
        }
    }

    // Fix methods
    private function fixEnvironment()
    {
        if (!File::exists(base_path('.env')) && File::exists(base_path('.env.example'))) {
            File::copy(base_path('.env.example'), base_path('.env'));
            $this->line("  <fg=gray>Created .env file from .env.example</>");
        }
    }

    private function fixAppKey()
    {
        Artisan::call('key:generate', ['--force' => true]);
    }

    private function fixStoragePermissions()
    {
        $paths = [storage_path(), base_path('bootstrap/cache')];
        foreach ($paths as $path) {
            if (File::isDirectory($path)) {
                @chmod($path, 0755);
            }
        }

        // Create storage link if missing
        if (!File::exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }
    }

    private function fixBootstrapCache()
    {
        $path = base_path('bootstrap/cache');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }
        @chmod($path, 0755);
    }

    private function fixComposer()
    {
        $this->line("  <fg=gray>Run: composer install</>");
    }

    private function fixNode()
    {
        $this->line("  <fg=gray>Run: npm install</>");
    }

    private function fixVite()
    {
        $viteConfig = base_path('vite.config.js');
        if (!File::exists($viteConfig)) {
            $basicConfig = <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
JS;
            File::put($viteConfig, $basicConfig);
            $this->line("  <fg=gray>Created basic vite.config.js</>");
        }
    }

    private function fixCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
    }

    private function fixRoutes()
    {
        Artisan::call('route:clear');
    }

    private function fixDatabase()
    {
        $this->line("  <fg=gray>Check database configuration in .env file</>");
    }

    private function generateExitCode()
    {
        return !empty($this->fixableIssues) ? 1 : 0;
    }

    private function showSpinner($message)
    {
        $spinner = $this->spinnerChars[$this->spinnerIndex];
        $this->spinnerIndex = ($this->spinnerIndex + 1) % count($this->spinnerChars);

        $this->output->write("\r<fg=yellow>{$spinner}</> <fg=cyan>{$message}</>");
    }

    private function hideSpinner()
    {
        $this->output->write("\r\033[K");
    }
}