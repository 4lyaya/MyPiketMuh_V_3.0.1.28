<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Absence;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Classroom;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        User::insert([
            [
                'name'     => 'Akmal Raditya Wijaya',
                'email'    => 'admin@mypiketmuh.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'     => 'Mahiru Shiina',
                'email'    => 'guru@mypiketmuh.com',
                'password' => Hash::make('password'),
                'role'     => 'guru',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Teachers
        $teachers = [
            [
                'name'   => 'Ahmad Fauzi',
                'phone'  => '081234567890',
                'status' => 'kepala sekolah',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Siti Nurhaliza',
                'phone'  => '081234567891',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Budi Santoso',
                'phone'  => '081234567892',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Dewi Lestari',
                'phone'  => '081234567893',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Hendra Wijaya',
                'phone'  => '081234567894',
                'status' => 'karyawan',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Ratna Sari',
                'phone'  => '081234567895',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Agus Setiawan',
                'phone'  => '081234567896',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Nur Aini',
                'phone'  => '081234567897',
                'status' => 'karyawan',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Rizky Kurniawan',
                'phone'  => '081234567898',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
            [
                'name'   => 'Maya Putri',
                'phone'  => '081234567899',
                'status' => 'guru',
                'alamat' => 'Banyuwangi'
            ],
        ];

        foreach ($teachers as $t) {
            Teacher::create([
                'name'   => $t['name'],
                'phone'  => $t['phone'],
                'status' => $t['status'],
                'alamat' => $t['alamat'],
            ]);
        }

        // 3. Classrooms

        // Kelas X (jurusan berbeda)
        $majorsX = ['TJKT', 'PPLG', 'TO', 'TP', 'LK'];

        // Kelas XI & XII (jurusan normal)
        $majorsXI_XII = ['RPL', 'TKJ', 'TBSM', 'TPFL', 'TKR', 'LK'];

        $levels = ['X', 'XI', 'XII'];

        foreach ($levels as $level) {
            if ($level === 'X') {
                foreach ($majorsX as $major) {
                    for ($i = 1; $i <= 2; $i++) {
                        Classroom::create([
                            'name' => "{$level} {$major} {$i}"
                        ]);
                    }
                }
            } else {
                foreach ($majorsXI_XII as $major) {
                    for ($i = 1; $i <= 2; $i++) {
                        Classroom::create([
                            'name' => "{$level} {$major} {$i}"
                        ]);
                    }
                }
            }
        }

        // 4. Absences (dummy untuk Januari–November 2025)
        $teacherIds = Teacher::pluck('id');
        $classIds   = Classroom::pluck('id');
        $reasons    = ['sakit', 'alpha', 'izin', 'terlambat', 'tugas_sekolah'];

        $startDate = Carbon::create(2025, 1, 1);
        $endDate   = Carbon::create(2025, 11, 30);

        foreach (range(1, 200) as $i) { // bikin 200 biar dashboard lu gak garing
            $absent = $teacherIds->random();
            $subst  = $teacherIds->whereNotIn('id', [$absent])->random();

            $randomDate = Carbon::createFromTimestamp(
                rand($startDate->timestamp, $endDate->timestamp)
            );

            Classroom::find($classIds->random())->absences()->create([
                'absent_teacher_id'     => $absent,
                'substitute_teacher_id' => $subst,
                'replaced_at'           => $randomDate,
                'periods_mask'          => rand(1, 127),
                'reason'                => $reasons[array_rand($reasons)],
                'note'                  => fake()->sentence(),
                'created_at'            => $randomDate,
                'updated_at'            => $randomDate,
            ]);
        }

        // 5. Settings
        Setting::firstOrCreate([], [
            'site_title' => 'Sistem Absensi',
            'site_logo' => null,
            'site_description' => 'Deskripsi',
        ]);
    }
}
