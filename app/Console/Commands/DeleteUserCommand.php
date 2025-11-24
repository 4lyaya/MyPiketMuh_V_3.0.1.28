<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class DeleteUserCommand extends Command
{
    protected $signature = 'user:delete
                            {--role= : Filter user berdasarkan role (admin/guru/dll)}
                            {--limit=50 : Limit jumlah data yang ditampilkan (default 50)}
                            {--id= : Hapus user berdasarkan ID langsung}
                            {--force : Skip konfirmasi penghapusan}
                            {--search= : Cari user berdasarkan nama/email}';

    protected $description = 'Hapus user berdasarkan pilihan interaktif (0 sampai total data)';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;

    public function handle()
    {
        $this->showHeader();

        // Mode langsung dengan ID
        if ($this->option('id')) {
            return $this->deleteByIdMode();
        }

        return $this->interactiveMode();
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>🗑️  USER DELETION MANAGER</>                                  <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Hapus user dengan sistem seleksi yang aman</fg=gray>                 <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function deleteByIdMode()
    {
        $userId = $this->option('id');

        $this->showSpinner("Mencari user ID: {$userId}...");
        $user = User::find($userId);
        $this->hideSpinner();

        if (!$user) {
            $this->showError("User dengan ID <fg=white>{$userId}</> tidak ditemukan!");
            return 1;
        }

        $this->showUserDetail($user);

        if ($this->option('force') || $this->confirmWithStyle("Yakin ingin menghapus user ini?")) {
            return $this->executeDeletion($user, true);
        }

        $this->showCancellation();
        return 0;
    }

    private function interactiveMode()
    {
        $role = $this->option('role');
        $limit = (int) $this->option('limit') ?: 50;
        $search = $this->option('search');

        $this->line("\n<fg=white;options=bold>🔍 MENCARI USER...</>");
        $this->showSearchCriteria($role, $limit, $search);

        $this->showSpinner("Loading data user...");
        $users = $this->fetchUsers($role, $limit, $search);
        $this->hideSpinner();

        if ($users->isEmpty()) {
            $this->showNoUsersFound();
            return 0;
        }

        $this->showUsersTable($users);

        $selectedUser = $this->selectUser($users);
        if (!$selectedUser) {
            return 0;
        }

        return $this->executeDeletion($selectedUser);
    }

    private function fetchUsers($role, $limit, $search)
    {
        $query = User::query()
            ->when($role, fn($q) => $q->where('role', $role))
            ->when($search, fn($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderBy('name', 'asc')
            ->limit($limit);

        return $query->get(['id', 'name', 'email', 'role', 'created_at']);
    }

    private function showSearchCriteria($role, $limit, $search)
    {
        $criteria = [];
        if ($role)
            $criteria[] = "<fg=cyan>Role:</> <fg=white>{$role}</>";
        if ($search)
            $criteria[] = "<fg=cyan>Search:</> <fg=white>{$search}</>";
        $criteria[] = "<fg=cyan>Limit:</> <fg=white>{$limit}</>";

        $this->line("  " . implode(' | ', $criteria));
    }

    private function showUsersTable($users)
    {
        $this->newLine();
        $this->line("<fg=blue>┌──────────────────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>📋 DAFTAR USER YANG TERSEDIA</>" . str_repeat(' ', 36) . "<fg=blue>│</>");
        $this->line("<fg=blue>├─────┬────────────┬──────────────────────┬──────────────────┬─────────────────────┤</>");
        $this->line("<fg=blue>│</> <fg=white>No</>  <fg=blue>│</> <fg=white>ID</>        <fg=blue>│</> <fg=white>Nama</>               <fg=blue>│</> <fg=white>Role</>            <fg=blue>│</> <fg=white>Dibuat</>             <fg=blue>│</>");
        $this->line("<fg=blue>├─────┼────────────┼──────────────────────┼──────────────────┼─────────────────────┤</>");

        foreach ($users as $i => $user) {
            $roleColor = $user->role === 'admin' ? 'yellow' : 'green';
            $created = $user->created_at?->format('d/m/Y H:i') ?? '—';

            $this->line(sprintf(
                "<fg=blue>│</> <fg=cyan>%-3s</> <fg=blue>│</> <fg=gray>%-10s</> <fg=blue>│</> <fg=white>%-20s</> <fg=blue>│</> <fg=%s>%-16s</> <fg=blue>│</> <fg=gray>%-19s</> <fg=blue>│</>",
                $i,
                $user->id,
                $this->truncate($user->name, 20),
                $roleColor,
                ucfirst($user->role),
                $created
            ));
        }

        $this->line("<fg=blue>└─────┴────────────┴──────────────────────┴──────────────────┴─────────────────────┘</>");
        $this->newLine();
    }

    private function selectUser($users)
    {
        $maxNumber = count($users) - 1;

        $choice = $this->askWithStyle(
            "Pilih user untuk dihapus",
            "Masukkan nomor (0-{$maxNumber}) atau ketik 'cancel' untuk batal"
        );

        if (strtolower($choice) === 'cancel') {
            return null;
        }

        if (!is_numeric($choice) || $choice < 0 || $choice > $maxNumber) {
            $this->showError("Nomor tidak valid! Harus antara 0 dan {$maxNumber}.");
            return null;
        }

        $selectedUser = $users[$choice];
        $this->showUserDetail($selectedUser);

        if (!$this->confirmWithStyle("Konfirmasi penghapusan user ini?")) {
            return null;
        }

        return $selectedUser;
    }

    private function showUserDetail($user)
    {
        $this->newLine();
        $this->line("<fg=yellow>┌──────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=yellow>│</> <fg=white;options=bold>👤 DETAIL USER YANG AKAN DIHAPUS</>" . str_repeat(' ', 23) . "<fg=yellow>│</>");
        $this->line("<fg=yellow>├──────────────────────────────────────────────────────────────┤</>");
        $this->line(sprintf(
            "<fg=yellow>│</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=yellow>│</>",
            "ID",
            $user->id,
            str_repeat(' ', 40 - strlen((string) $user->id))
        ));
        $this->line(sprintf(
            "<fg=yellow>│</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=yellow>│</>",
            "Nama",
            $user->name,
            str_repeat(' ', 40 - strlen($user->name))
        ));
        $this->line(sprintf(
            "<fg=yellow>│</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=yellow>│</>",
            "Email",
            $user->email,
            str_repeat(' ', 40 - strlen($user->email))
        ));
        $this->line(sprintf(
            "<fg=yellow>│</> <fg=cyan>%-8s:</> <fg=%s>%s</>%s<fg=yellow>│</>",
            "Role",
            $user->role === 'admin' ? 'yellow' : 'green',
            strtoupper($user->role),
            str_repeat(' ', 41 - strlen($user->role))
        ));
        $this->line(sprintf(
            "<fg=yellow>│</> <fg=cyan>%-8s:</> <fg=gray>%s</>%s<fg=yellow>│</>",
            "Dibuat",
            $user->created_at?->format('d/m/Y H:i') ?? '—',
            str_repeat(' ', 33)
        ));
        $this->line("<fg=yellow>└──────────────────────────────────────────────────────────────┘</>");
    }

    private function executeDeletion($user, $isIdMode = false)
    {
        $this->showSpinner("Menghapus user dari database...");

        try {
            $userName = $user->name;
            $userEmail = $user->email;
            $userId = $user->id;

            $user->delete();

            $this->hideSpinner();
            $this->showSuccess($userName, $userEmail, $userId, $isIdMode);
            return 0;

        } catch (\Exception $e) {
            $this->hideSpinner();
            $this->showError("Gagal menghapus user: " . $e->getMessage());
            return 1;
        }
    }

    private function showSuccess($userName, $userEmail, $userId, $isIdMode = false)
    {
        $this->newLine();
        $this->line("<fg=green>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=green>║</> <fg=white;options=bold>✅ USER BERHASIL DIHAPUS!</>" . str_repeat(' ', 28) . "<fg=green>║</>");
        $this->line("<fg=green>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=green>║</>" . str_repeat(' ', 58) . "<fg=green>║</>");
        $this->line(sprintf(
            "<fg=green>║</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=green>║</>",
            "Nama",
            $userName,
            str_repeat(' ', 40 - strlen($userName))
        ));
        $this->line(sprintf(
            "<fg=green>║</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=green>║</>",
            "Email",
            $userEmail,
            str_repeat(' ', 40 - strlen($userEmail))
        ));
        $this->line(sprintf(
            "<fg=green>║</> <fg=cyan>%-8s:</> <fg=white>%s</>%s<fg=green>║</>",
            "ID",
            $userId,
            str_repeat(' ', 40 - strlen((string) $userId))
        ));
        if ($isIdMode) {
            $this->line("<fg=green>║</> <fg=yellow>⚡ Mode: Direct ID deletion</" . str_repeat(' ', 28) . "<fg=green>║</>");
        }
        $this->line("<fg=green>║</>" . str_repeat(' ', 58) . "<fg=green>║</>");
        $this->line("<fg=green>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showNoUsersFound()
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>🔍 TIDAK ADA USER DITEMUKAN</>" . str_repeat(' ', 27) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>║</>" . str_repeat(' ', 58) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Tidak ada user yang sesuai dengan kriteria pencarian.</>  <fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Coba ubah filter role, search, atau limit.</>            <fg=yellow>║</>");
        $this->line("<fg=yellow>║</>" . str_repeat(' ', 58) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ GAGAL MENGHAPUS USER</>" . str_repeat(' ', 31) . "<fg=red>║</>");
        $this->line("<fg=red>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=red>║</> <fg=white>{$message}</" . str_repeat(' ', 54 - strlen(strip_tags($message))) . "<fg=red>║</>");
        $this->line("<fg=red>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showCancellation()
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>⏹️  PROSES DIBATALKAN</>" . str_repeat(' ', 35) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Tidak ada user yang dihapus.</fg=gray>" . str_repeat(' ', 27) . "<fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function askWithStyle($title, $prompt)
    {
        $this->line("<fg=cyan>❓ {$title}</>");
        return $this->ask("<fg=gray>  {$prompt}</>");
    }

    private function confirmWithStyle($question)
    {
        return $this->confirm("<fg=yellow>❓ {$question}</>", false);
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