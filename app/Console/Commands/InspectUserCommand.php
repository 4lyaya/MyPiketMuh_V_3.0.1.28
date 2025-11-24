<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class InspectUserCommand extends Command
{
    protected $signature = 'user:inspect
                            {--id= : Lihat user berdasarkan ID}
                            {--email= : Lihat user berdasarkan email}
                            {--search= : Cari nama atau email (LIKE)}
                            {--role= : Filter berdasarkan role (admin/guru)}
                            {--limit=10 : Limit hasil (default 10)}
                            {--export= : Export ke file (json/csv)}';

    protected $description = 'Cek / cari data user (list, filter, sort alphabetically)';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;

    public function handle()
    {
        $this->showHeader();

        // Handle export option
        if ($this->option('export')) {
            return $this->exportMode();
        }

        $id = $this->option('id');
        $email = $this->option('email');
        $search = $this->option('search');
        $role = $this->option('role');
        $limit = (int) $this->option('limit') ?: 10;

        if ($id) {
            return $this->showUserById($id);
        }

        if ($email) {
            return $this->showUserByEmail($email);
        }

        if ($search) {
            return $this->showSearchResults($search, $role, $limit);
        }

        return $this->showUserList($role, $limit);
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🔍 USER INSPECTION TOOL</>                                   <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Cari dan inspeksi data user dengan berbagai filter</fg=gray>         <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showUserById($id)
    {
        $this->showSpinner("Mencari user ID: {$id}...");
        $user = User::find($id);
        $this->hideSpinner();

        if (!$user) {
            $this->showError("User dengan ID <fg=white>{$id}</> tidak ditemukan!");
            return 1;
        }

        $this->showUserDetail($user, 'ID Search');
        return 0;
    }

    private function showUserByEmail($email)
    {
        $this->showSpinner("Mencari user email: {$email}...");
        $user = User::where('email', $email)->first();
        $this->hideSpinner();

        if (!$user) {
            $this->showError("User dengan email <fg=white>{$email}</> tidak ditemukan!");
            return 1;
        }

        $this->showUserDetail($user, 'Email Search');
        return 0;
    }

    private function showSearchResults($search, $role, $limit)
    {
        $this->line("\n<fg=white;options=bold>🔍 PENCARIAN USER:</>");
        $this->showSearchCriteria($search, $role, $limit);

        $this->showSpinner("Menjalankan pencarian...");
        $users = User::query()
            ->when($role, fn($q) => $q->where('role', $role))
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->limit($limit)
            ->get(['id', 'name', 'email', 'role', 'created_at', 'email_verified_at']);
        $this->hideSpinner();

        if ($users->isEmpty()) {
            $this->showNoResults($search);
            return 0;
        }

        $this->showUsersTable($users, "Hasil Pencarian: '{$search}'");
        $this->showResultsSummary($users->count(), $limit);

        return 0;
    }

    private function showUserList($role, $limit)
    {
        $this->line("\n<fg=white;options=bold>📋 DAFTAR USER:</>");
        $this->showSearchCriteria('all', $role, $limit);

        $this->showSpinner("Mengambil data user...");
        $users = User::query()
            ->when($role, fn($q) => $q->where('role', $role))
            ->orderBy('name', 'asc')
            ->limit($limit)
            ->get(['id', 'name', 'email', 'role', 'created_at', 'email_verified_at']);
        $this->hideSpinner();

        if ($users->isEmpty()) {
            $this->showNoUsers();
            return 0;
        }

        $this->showUsersTable($users, "User List - Sorted Alphabetically");
        $this->showResultsSummary($users->count(), $limit);

        return 0;
    }

    private function showUserDetail($user, $context = 'User Detail')
    {
        $roleColor = $user->role === 'admin' ? 'yellow' : 'green';
        $verifiedStatus = $user->email_verified_at ?
            "<fg=green>✅ " . $user->email_verified_at->format('d/m/Y H:i') . "</>" :
            "<fg=red>❌ Not Verified</>";

        $this->newLine();
        $this->line("<fg=blue>┌──────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>👤 {$context}</>" . str_repeat(' ', 50 - strlen($context)) . "<fg=blue>│</>");
        $this->line("<fg=blue>├──────────────────────────────────────────────────────────────┤</>");

        $this->showDetailRow("ID", $user->id);
        $this->showDetailRow("Nama", $user->name);
        $this->showDetailRow("Email", $user->email);
        $this->showDetailRow("Role", "<fg={$roleColor}>" . strtoupper($user->role) . "</>");
        $this->showDetailRow("Verified", $verifiedStatus);
        $this->showDetailRow("Created", $user->created_at->format('d/m/Y H:i'));
        $this->showDetailRow("Updated", $user->updated_at->format('d/m/Y H:i'));

        $this->line("<fg=blue>└──────────────────────────────────────────────────────────────┘</>");

        // Quick actions suggestion
        $this->newLine();
        $this->line("<fg=gray>💡 Quick Actions:</>");
        $this->line("  <fg=cyan>php artisan user:delete --id={$user->id}</>    <fg=gray># Hapus user ini</>");
        $this->line("  <fg=cyan>php artisan user:inspect --role={$user->role}</> <fg=gray># Lihat user dengan role sama</>");
    }

    private function showUsersTable($users, $title)
    {
        $this->newLine();
        $this->line("<fg=blue>┌──────────────────────────────────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>📋 {$title}</>" . str_repeat(' ', 85 - strlen($title)) . "<fg=blue>│</>");
        $this->line("<fg=blue>├─────┬──────────────────────┬──────────────────────────┬────────────┬─────────────────────┤</>");
        $this->line("<fg=blue>│</> <fg=white>ID</>   <fg=blue>│</> <fg=white>Nama</>               <fg=blue>│</> <fg=white>Email</>                   <fg=blue>│</> <fg=white>Role</>      <fg=blue>│</> <fg=white>Dibuat</>             <fg=blue>│</>");
        $this->line("<fg=blue>├─────┼──────────────────────┼──────────────────────────┼────────────┼─────────────────────┤</>");

        foreach ($users as $user) {
            $roleColor = $user->role === 'admin' ? 'yellow' : 'green';
            $verifiedIcon = $user->email_verified_at ? '✅' : '❌';

            $this->line(sprintf(
                "<fg=blue>│</> <fg=cyan>%-5s</> <fg=blue>│</> <fg=white>%-20s</> <fg=blue>│</> <fg=gray>%-24s</> <fg=blue>│</> <fg=%s>%-10s</> <fg=blue>│</> <fg=gray>%-19s</> <fg=blue>│</>",
                $user->id,
                $this->truncate($user->name, 20),
                $this->truncate($user->email, 24),
                $roleColor,
                ucfirst($user->role),
                $user->created_at->format('d/m/Y H:i')
            ));
        }

        $this->line("<fg=blue>└─────┴──────────────────────┴──────────────────────────┴────────────┴─────────────────────┘</>");
    }

    private function showDetailRow($label, $value)
    {
        $valueLength = strlen(strip_tags($value)); // Remove tags for length calculation
        $padding = 50 - $valueLength;
        $this->line("<fg=blue>│</> <fg=cyan>" . str_pad($label, 12) . ":</> <fg=white>{$value}</>" . str_repeat(' ', $padding) . "<fg=blue>│</>");
    }

    private function showSearchCriteria($search, $role, $limit)
    {
        $criteria = [];
        if ($search !== 'all')
            $criteria[] = "<fg=cyan>Search:</> <fg=white>{$search}</>";
        if ($role)
            $criteria[] = "<fg=cyan>Role:</> <fg=white>{$role}</>";
        $criteria[] = "<fg=cyan>Limit:</> <fg=white>{$limit}</>";

        $this->line("  " . implode(' | ', $criteria));
    }

    private function showResultsSummary($count, $limit)
    {
        $this->newLine();
        $this->line("<fg=green>📊 Menampilkan <fg=white>{$count}</fg> user" .
            ($count >= $limit ? " <fg=yellow>(limit reached)</fg>" : "") . "</>");
    }

    private function showNoResults($search)
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>🔍 TIDAK ADA HASIL DITEMUKAN</>" . str_repeat(' ', 27) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=yellow>║</> <fg=gray>Pencarian untuk: '{$search}' tidak menghasilkan hasil.</>   <fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Coba gunakan kata kunci yang berbeda atau kurangi filter.</> <fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showNoUsers()
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>📭 TIDAK ADA USER DITEMUKAN</>" . str_repeat(' ', 29) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Tidak ada user yang sesuai dengan kriteria filter.</>     <fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ GAGAL MENCARI USER</>" . str_repeat(' ', 35) . "<fg=red>║</>");
        $this->line("<fg=red>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=red>║</> <fg=white>{$message}</>" . str_repeat(' ', 54 - strlen(strip_tags($message))) . "<fg=red>║</>");
        $this->line("<fg=red>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function exportMode()
    {
        $format = $this->option('export');
        $role = $this->option('role');
        $limit = (int) $this->option('limit') ?: 1000;

        if (!in_array($format, ['json', 'csv'])) {
            $this->showError("Format export tidak valid. Gunakan: json atau csv");
            return 1;
        }

        $this->showSpinner("Mempersiapkan data untuk export...");
        $users = User::query()
            ->when($role, fn($q) => $q->where('role', $role))
            ->orderBy('name', 'asc')
            ->limit($limit)
            ->get();
        $this->hideSpinner();

        if ($users->isEmpty()) {
            $this->showNoUsers();
            return 0;
        }

        $filename = $this->exportData($users, $format);
        $this->showExportSuccess($filename, $users->count(), $format);

        return 0;
    }

    private function exportData($users, $format)
    {
        $timestamp = date('Y-m-d_H-i-s');
        $filename = "users_export_{$timestamp}.{$format}";

        if ($format === 'json') {
            $data = $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'email_verified_at' => $user->email_verified_at,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ];
            })->toArray();

            file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
        } else {
            // CSV
            $handle = fopen($filename, 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Role', 'Email Verified', 'Created At', 'Updated At']);

            foreach ($users as $user) {
                fputcsv($handle, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->email_verified_at?->toDateTimeString(),
                    $user->created_at->toDateTimeString(),
                    $user->updated_at->toDateTimeString(),
                ]);
            }
            fclose($handle);
        }

        return $filename;
    }

    private function showExportSuccess($filename, $count, $format)
    {
        $this->newLine();
        $this->line("<fg=green>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=green>║</> <fg=white;options=bold>💾 EXPORT BERHASIL</>" . str_repeat(' ', 40) . "<fg=green>║</>");
        $this->line("<fg=green>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=green>║</> <fg=cyan>File:</> <fg=white>{$filename}</>" . str_repeat(' ', 44 - strlen($filename)) . "<fg=green>║</>");
        $this->line("<fg=green>║</> <fg=cyan>Format:</> <fg=white>" . strtoupper($format) . "</>" . str_repeat(' ', 43) . "<fg=green>║</>");
        $this->line("<fg=green>║</> <fg=cyan>Records:</> <fg=white>{$count} users</>" . str_repeat(' ', 38) . "<fg=green>║</>");
        $this->line("<fg=green>╚══════════════════════════════════════════════════════════════╝</>");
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

    private function truncate($string, $length)
    {
        if (strlen($string) <= $length) {
            return $string;
        }
        return substr($string, 0, $length - 3) . '...';
    }
}