<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    protected $signature = 'user:create
                            {--name= : Nama user (opsional)}
                            {--role= : Role user (admin/guru) - opsional}
                            {--quick : Mode cepat dengan nilai default}';

    protected $description = 'Buat user baru dengan domain email otomatis 😎';

    private $spinnerChars = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];
    private $spinnerIndex = 0;

    public function handle()
    {
        $this->showHeader();

        if ($this->option('quick')) {
            return $this->quickMode();
        }

        return $this->interactiveMode();
    }

    private function showHeader()
    {
        $this->line("\n<fg=blue>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=blue>║</> <fg=cyan;options=bold>👤 USER CREATION WIZARD</>                                  <fg=blue>║</>");
        $this->line("<fg=blue>║</> <fg=gray>Buat user baru dengan sistem email otomatis</fg=gray>               <fg=blue>║</>");
        $this->line("<fg=blue>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function interactiveMode()
    {
        $this->line("\n<fg=white;options=bold>📝 INPUT DATA USER:</>");

        // Input data dengan animasi
        $name = $this->getInputWithSpinner('Nama lengkap', $this->option('name'));
        $role = $this->getRoleWithSpinner($this->option('role'));
        $password = $this->getPasswordWithSpinner();

        // Generate email
        $emailData = $this->generateEmail($name);
        $email = $emailData['email'];
        $username = $emailData['username'];

        $this->showUserPreview($name, $email, $role);

        if ($this->confirmWithStyle('Konfirmasi pembuatan user?')) {
            return $this->createUser($name, $email, $password, $role);
        }

        $this->showCancellation();
        return 1;
    }

    private function quickMode()
    {
        $this->line("\n<fg=yellow>⚡ MODE CEPAT DIAKTIFKAN</>");

        $name = $this->option('name') ?: 'Default User';
        $role = $this->option('role') ?: 'guru';
        $password = 'password123'; // Default password untuk quick mode

        $emailData = $this->generateEmail($name);
        $email = $emailData['email'];

        $this->line("\n<fg=white;options=bold>🚀 MEMBUAT USER DENGAN SETTING DEFAULT:</>");
        $this->showQuickPreview($name, $email, $role);

        return $this->createUser($name, $email, $password, $role, true);
    }

    private function getInputWithSpinner($label, $default = null)
    {
        $this->showSpinner("{$label}...");

        if ($default) {
            $this->hideSpinner();
            $this->line("<fg=green>✅</> <fg=cyan>{$label}:</> <fg=white>{$default}</> <fg=gray>(from option)</>");
            return $default;
        }

        $this->hideSpinner();
        $value = $this->ask("{$label}");

        // Validasi input tidak kosong
        while (empty(trim($value))) {
            $this->error('  ❌ Input tidak boleh kosong!');
            $value = $this->ask("{$label}");
        }

        return trim($value);
    }

    private function getRoleWithSpinner($default = null)
    {
        $this->showSpinner("Memilih role...");

        if ($default && in_array($default, ['admin', 'guru'])) {
            $this->hideSpinner();
            $this->line("<fg=green>✅</> <fg=cyan>Role:</> <fg=white>" . ucfirst($default) . "</> <fg=gray>(from option)</>");
            return $default;
        }

        $this->hideSpinner();
        $role = $this->choice(
            'Pilih role user',
            ['admin' => '👑 Administrator', 'guru' => '👨‍🏫 Guru'],
            'guru'
        );

        return $role;
    }

    private function getPasswordWithSpinner()
    {
        $this->showSpinner("Membuat password...");
        $this->hideSpinner();

        $password = $this->secret('🔒  Password user');

        // Validasi password
        while (strlen($password) < 6) {
            $this->error('  ❌ Password minimal 6 karakter!');
            $password = $this->secret('🔒  Password user');
        }

        $confirmPassword = $this->secret('🔒  Konfirmasi password');

        while ($password !== $confirmPassword) {
            $this->error('  ❌ Password tidak cocok!');
            $password = $this->secret('🔒  Password user');
            $confirmPassword = $this->secret('🔒  Konfirmasi password');
        }

        return $password;
    }

    private function generateEmail($name)
    {
        $this->showSpinner("Generate email otomatis...");
        usleep(800000); // Simulate processing

        $username = strtolower(preg_replace('/[^a-zA-Z0-9.]/', '', str_replace(' ', '.', trim($name))));
        $email = $username . '@mypiketmuh.id';

        $this->hideSpinner();
        $this->line("<fg=green>✅</> <fg=cyan>Email generated:</> <fg=white>{$email}</>");

        return ['email' => $email, 'username' => $username];
    }

    private function showUserPreview($name, $email, $role)
    {
        $this->line("\n<fg=blue>┌──────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=blue>│</> <fg=white;options=bold>📋 PREVIEW DATA USER</>                                  <fg=blue>│</>");
        $this->line("<fg=blue>├──────────────────────────────────────────────────────────────┤</>");
        $this->line(sprintf(
            "<fg=blue>│</> <fg=cyan>%-12s:</> <fg=white>%s</>%s<fg=blue>│</>",
            "Nama",
            $name,
            str_repeat(' ', 36 - strlen($name))
        ));
        $this->line(sprintf(
            "<fg=blue>│</> <fg=cyan>%-12s:</> <fg=white>%s</>%s<fg=blue>│</>",
            "Email",
            $email,
            str_repeat(' ', 36 - strlen($email))
        ));
        $this->line(sprintf(
            "<fg=blue>│</> <fg=cyan>%-12s:</> <fg=%s>%s</>%s<fg=blue>│</>",
            "Role",
            $role === 'admin' ? 'yellow' : 'green',
            strtoupper($role),
            str_repeat(' ', 37 - strlen($role))
        ));
        $this->line("<fg=blue>└──────────────────────────────────────────────────────────────┘</>");
    }

    private function showQuickPreview($name, $email, $role)
    {
        $this->line("\n<fg=yellow>┌──────────────────────────────────────────────────────────────┐</>");
        $this->line("<fg=yellow>│</> <fg=white;options=bold>⚡ QUICK MODE - DEFAULT SETTINGS</>                         <fg=yellow>│</>");
        $this->line("<fg=yellow>├──────────────────────────────────────────────────────────────┤</>");
        $this->line("<fg=yellow>│</> <fg=cyan>Nama  :</> <fg=white>{$name}</>" . str_repeat(' ', 40 - strlen($name)) . "<fg=yellow>│</>");
        $this->line("<fg=yellow>│</> <fg=cyan>Email :</> <fg=white>{$email}</" . str_repeat(' ', 40 - strlen($email)) . "<fg=yellow>│</>");
        $this->line("<fg=yellow>│</> <fg=cyan>Role  :</> <fg=" . ($role === 'admin' ? 'yellow' : 'green') . ">" . strtoupper($role) . "</" . str_repeat(' ', 42 - strlen($role)) . "<fg=yellow>│</>");
        $this->line("<fg=yellow>│</> <fg=cyan>Pass  :</> <fg=gray>password123 (default)</" . str_repeat(' ', 25) . "<fg=yellow>│</>");
        $this->line("<fg=yellow>└──────────────────────────────────────────────────────────────┘</>");
    }

    private function confirmWithStyle($question)
    {
        $this->newLine();
        return $this->confirm(
            "<fg=yellow>❓</> <fg=white>{$question}</> <fg=gray>(yes/no)</>",
            true
        );
    }

    private function createUser($name, $email, $password, $role, $isQuick = false)
    {
        $this->showSpinner("Membuat user di database...");

        // Cek duplikasi email
        if (User::where('email', $email)->exists()) {
            $this->hideSpinner();
            $this->showError("Email <fg=white>{$email}</> sudah terdaftar!");
            $this->line("<fg=gray>Gunakan nama yang berbeda atau edit manual.</>");
            return 1;
        }

        try {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => $role,
                'email_verified_at' => now(),
            ]);

            $this->hideSpinner();
            $this->showSuccess($name, $email, $role, $isQuick);
            return 0;

        } catch (\Exception $e) {
            $this->hideSpinner();
            $this->showError("Gagal membuat user: " . $e->getMessage());
            return 1;
        }
    }

    private function showSuccess($name, $email, $role, $isQuick = false)
    {
        $this->newLine();
        $this->line("<fg=green>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=green>║</> <fg=white;options=bold>✅ USER BERHASIL DIBUAT!</>                                  <fg=green>║</>");
        $this->line("<fg=green>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=green>║</> <fg=cyan>Nama  :</> <fg=white>{$name}</>" . str_repeat(' ', 40 - strlen($name)) . "<fg=green>║</>");
        $this->line("<fg=green>║</> <fg=cyan>Email :</> <fg=white>{$email}</" . str_repeat(' ', 40 - strlen($email)) . "<fg=green>║</>");
        $this->line("<fg=green>║</> <fg=cyan>Role  :</> <fg=" . ($role === 'admin' ? 'yellow' : 'green') . ">" . strtoupper($role) . "</" . str_repeat(' ', 42 - strlen($role)) . "<fg=green>║</>");
        if ($isQuick) {
            $this->line("<fg=green>║</> <fg=yellow>⚠️  Gunakan default password: password123</" . str_repeat(' ', 19) . "<fg=green>║</>");
        }
        $this->line("<fg=green>╚══════════════════════════════════════════════════════════════╝</>");

        $this->newLine();
        $this->line("<fg=gray>💡 Tips: User dapat login langsung ke sistem.</>");
    }

    private function showError($message)
    {
        $this->newLine();
        $this->line("<fg=red>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=red>║</> <fg=white;options=bold>❌ GAGAL MEMBUAT USER</>                                    <fg=red>║</>");
        $this->line("<fg=red>╠══════════════════════════════════════════════════════════════╣</>");
        $this->line("<fg=red>║</> <fg=white>{$message}</" . str_repeat(' ', 54 - strlen(strip_tags($message))) . "<fg=red>║</>");
        $this->line("<fg=red>╚══════════════════════════════════════════════════════════════╝</>");
    }

    private function showCancellation()
    {
        $this->newLine();
        $this->line("<fg=yellow>╔══════════════════════════════════════════════════════════════╗</>");
        $this->line("<fg=yellow>║</> <fg=white;options=bold>⏹️  PROSES DIBATALKAN</>                                    <fg=yellow>║</>");
        $this->line("<fg=yellow>║</> <fg=gray>Tidak ada user yang dibuat.</fg=gray>                         <fg=yellow>║</>");
        $this->line("<fg=yellow>╚══════════════════════════════════════════════════════════════╝</>");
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