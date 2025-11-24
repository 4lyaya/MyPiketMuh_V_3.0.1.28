<?php

namespace App\Console\Commands;

use App\Exports\TeachersExport;
use App\Exports\ClassroomsExport;
use App\Exports\AbsencesExport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Storage;

class BackupAllData extends Command
{
    protected $signature = 'backup:all
                            {type=excel : Tipe backup (excel/pdf/both)}
                            {--path=backups/ : Custom path untuk penyimpanan}
                            {--filename= : Custom nama file}
                            {--compress : Kompres file backup}
                            {--chunk-size=1000 : Ukuran chunk untuk data besar}';

    protected $description = 'Backup semua tabel ke Excel/PDF dengan progress tracking';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;
    private $startTime;
    private $backupFiles = [];

    public function handle()
    {
        $this->startTime = microtime(true);
        $this->showHeader();

        $type = $this->argument('type');
        $path = $this->option('path');
        $filename = $this->option('filename');
        $compress = $this->option('compress');

        // Validasi type
        if (!in_array($type, ['excel', 'pdf', 'both'])) {
            $this->showError("Type backup tidak valid. Gunakan: excel, pdf, atau both");
            return 1;
        }

        try {
            // Buat directory jika belum ada
            $this->ensureBackupDirectory($path);

            $results = [];

            if ($type === 'excel' || $type === 'both') {
                $results['excel'] = $this->backupExcel($path, $filename);
            }

            if ($type === 'pdf' || $type === 'both') {
                $results['pdf'] = $this->backupPdf($path, $filename);
            }

            if ($compress) {
                $results['compress'] = $this->compressBackup($path, $filename);
            }

            $this->showCompletion($results, $type, $compress);

            return 0;

        } catch (\Exception $e) {
            $this->showError("Backup gagal: " . $e->getMessage());
            return 1;
        }
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>💾 DATA BACKUP SYSTEM</>                                    <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Backup otomatis semua data ke format Excel/PDF</fg=gray>            <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        $this->line("\n<fg=white;options=bold>📋 TABEL YANG AKAN DIBACKUP:</>");
        $this->line("  <fg=cyan>•</> Teachers (Guru)");
        $this->line("  <fg=cyan>•</> Classrooms (Kelas)");
        $this->line("  <fg=cyan>•</> Absences (Absensi)");
    }

    private function ensureBackupDirectory($path)
    {
        $fullPath = storage_path("app/{$path}");
        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0755, true);
            $this->line("<fg=green>✅</> Directory backup dibuat: <fg=gray>{$fullPath}</>");
        }
    }

    private function backupExcel($path, $customFilename = null)
    {
        $this->newLine();
        $this->line("<fg=white;options=bold>📊 MEMULAI BACKUP EXCEL:</>");

        $exports = [
            'teachers' => ['export' => new TeachersExport(), 'name' => 'Data Guru'],
            'classrooms' => ['export' => new ClassroomsExport(), 'name' => 'Data Kelas'],
            'absences' => ['export' => new AbsencesExport(), 'name' => 'Data Absensi'],
        ];

        $results = [];
        $timestamp = date('Y-m-d_H-i-s');

        foreach ($exports as $key => $exportData) {
            $filename = $customFilename ?
                "{$customFilename}_{$key}.xlsx" :
                "{$key}_backup_{$timestamp}.xlsx";

            $fullPath = "{$path}{$filename}";

            $this->showSpinner("Backup {$exportData['name']}...");

            try {
                Excel::store($exportData['export'], $fullPath, 'local');

                $fileSize = $this->getFileSize($fullPath);
                $this->hideSpinner();
                $this->line("<fg=green>✅</> <fg=cyan>{$exportData['name']}:</> <fg=white>{$filename}</> <fg=gray>({$fileSize})</>");

                $results[$key] = [
                    'filename' => $filename,
                    'size' => $fileSize,
                    'path' => $fullPath
                ];
                $this->backupFiles[] = $fullPath;

            } catch (\Exception $e) {
                $this->hideSpinner();
                $this->line("<fg=red>❌</> <fg=cyan>{$exportData['name']}:</> <fg=red>Gagal - {$e->getMessage()}</>");
                $results[$key] = ['error' => $e->getMessage()];
            }
        }

        return $results;
    }

    private function backupPdf($path, $customFilename = null)
    {
        $this->newLine();
        $this->line("<fg=white;options=bold>📄 MEMULAI BACKUP PDF:</>");

        $timestamp = date('Y-m-d_H-i-s');
        $filename = $customFilename ?
            "{$customFilename}_full.pdf" :
            "full_backup_{$timestamp}.pdf";

        $fullPath = "{$path}{$filename}";

        $this->showSpinner("Generating PDF report...");

        try {
            $mpdf = new Mpdf([
                'orientation' => 'P',
                'format' => 'A4',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 15,
                'margin_bottom' => 15,
                'margin_header' => 5,
                'margin_footer' => 5,
            ]);

            // Add custom header
            $mpdf->SetHTMLHeader('
                <div style="text-align: center; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
                    <h2 style="color: #2c5282; margin: 0;">SISTEM BACKUP DATA</h2>
                    <p style="color: #666; margin: 5px 0;">Generated on: ' . date('Y-m-d H:i:s') . '</p>
                </div>
            ');

            // Add content
            $html = view('exports.pdf.all')->render();
            $mpdf->WriteHTML($html);

            $mpdf->Output(storage_path("app/{$fullPath}"), 'F');

            $fileSize = $this->getFileSize($fullPath);
            $this->hideSpinner();
            $this->line("<fg=green>✅</> <fg=cyan>PDF Report:</> <fg=white>{$filename}</> <fg=gray>({$fileSize})</>");

            $this->backupFiles[] = $fullPath;

            return [
                'filename' => $filename,
                'size' => $fileSize,
                'path' => $fullPath
            ];

        } catch (\Exception $e) {
            $this->hideSpinner();
            $this->line("<fg=red>❌</> <fg=cyan>PDF Report:</> <fg=red>Gagal - {$e->getMessage()}</>");
            return ['error' => $e->getMessage()];
        }
    }

    private function compressBackup($path, $customFilename = null)
    {
        $this->newLine();
        $this->line("<fg=white;options=bold>🗜️  KOMPRESI BACKUP:</>");

        if (empty($this->backupFiles)) {
            $this->line("<fg=yellow>⚠️</> <fg=gray>Tidak ada file untuk dikompresi</>");
            return null;
        }

        $timestamp = date('Y-m-d_H-i-s');
        $zipFilename = $customFilename ?
            "{$customFilename}_backup.zip" :
            "full_backup_{$timestamp}.zip";

        $fullZipPath = "{$path}{$zipFilename}";

        $this->showSpinner("Membuat file ZIP...");

        try {
            $zip = new \ZipArchive();
            if ($zip->open(storage_path("app/{$fullZipPath}"), \ZipArchive::CREATE) === TRUE) {
                foreach ($this->backupFiles as $file) {
                    if (Storage::exists($file)) {
                        $zip->addFile(storage_path("app/{$file}"), basename($file));
                    }
                }
                $zip->close();

                $zipSize = $this->getFileSize($fullZipPath);
                $this->hideSpinner();
                $this->line("<fg=green>✅</> <fg=cyan>ZIP Archive:</> <fg=white>{$zipFilename}</> <fg=gray>({$zipSize})</>");

                return [
                    'filename' => $zipFilename,
                    'size' => $zipSize,
                    'path' => $fullZipPath,
                    'files_count' => count($this->backupFiles)
                ];

            } else {
                throw new \Exception("Gagal membuat file ZIP");
            }

        } catch (\Exception $e) {
            $this->hideSpinner();
            $this->line("<fg=red>❌</> <fg=cyan>ZIP Archive:</> <fg=red>Gagal - {$e->getMessage()}</>");
            return ['error' => $e->getMessage()];
        }
    }

    private function getFileSize($path)
    {
        $size = Storage::size($path);
        return $this->formatBytes($size);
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

    private function showCompletion($results, $type, $compress)
    {
        $totalTime = number_format(microtime(true) - $this->startTime, 2);
        $successCount = 0;
        $errorCount = 0;

        // Count successes and errors
        foreach ($results as $resultType => $data) {
            if ($data && !isset($data['error'])) {
                if (is_array($data)) {
                    foreach ($data as $item) {
                        if (isset($item['error'])) {
                            $errorCount++;
                        } else {
                            $successCount++;
                        }
                    }
                } else {
                    $successCount++;
                }
            } elseif (isset($data['error'])) {
                $errorCount++;
            }
        }

        $this->newLine();
        $this->line("<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=green;options=bold>✅ BACKUP COMPLETE</>" . str_repeat(' ', 37) . "<fg=blue>║</>");
        $this->line("<fg=blue>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=blue>║</> <fg=white>Ringkasan:</>" . str_repeat(' ', 45) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=green>✅ {$successCount} berhasil</>  <fg=red>❌ {$errorCount} gagal</>" .
            str_repeat(' ', 25 - (strlen($successCount) + strlen($errorCount))) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=cyan>Type:</> <fg=white>" . strtoupper($type) . "</>" .
            str_repeat(' ', 42 - strlen($type)) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=cyan>Kompresi:</> " .
            ($compress ? "<fg=green>ENABLED</>" : "<fg=gray>DISABLED</>") .
            str_repeat(' ', 35) . "<fg=blue>║</>");
        $this->line("<fg=blue>║</>   <fg=cyan>Waktu:</> <fg=white>{$totalTime}s</>" . str_repeat(' ', 38) . "<fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");

        // Show file locations
        $this->newLine();
        $this->line("<fg=white;options=bold>📁 FILE BACKUP:</>");
        foreach ($this->backupFiles as $file) {
            $this->line("  <fg=cyan>•</> <fg=gray>storage/app/{$file}</>");
        }

        // Quick actions
        $this->newLine();
        $this->line("<fg=gray>💡 Quick Actions:</>");
        $this->line("  <fg=cyan>php artisan backup:all excel --compress</>    <fg=gray># Backup Excel + kompresi</>");
        $this->line("  <fg=cyan>php artisan backup:all both --path=mybackup/</> <fg=gray># Both formats + custom path</>");
        $this->line("  <fg=cyan>php artisan backup:all pdf --filename=report</>  <fg=gray># PDF dengan custom name</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ BACKUP GAGAL</>" . str_repeat(' ', 40) . "<fg=red>║</>");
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