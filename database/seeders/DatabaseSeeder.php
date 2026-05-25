<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\EvaluationCategory;
use App\Models\EmployeeEvaluation;
use App\Models\Attendance;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Buat Akun Admin Panel
        User::firstOrCreate(
            ['email' => 'admin@admin.com'], // Cek agar tidak duplikat
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'), // Password default: password
            ]
        );

        // 1. Buat Data Pegawai
        $emp1 = Employee::create([
            'rfid_id' => '1122334455',
            'nama' => 'Christopher Pudidi',
            'nip' => 'EMP-001',
            'departemen' => 'IT & Engineering',
        ]);

        $emp2 = Employee::create([
            'rfid_id' => '9988776655',
            'nama' => 'Siti Aminah',
            'nip' => 'EMP-002',
            'departemen' => 'Human Resources',
        ]);

        $emp3 = Employee::create([
            'rfid_id' => '5544332211',
            'nama' => 'Budi Santoso',
            'nip' => 'EMP-003',
            'departemen' => 'Operations',
        ]);

        // 2. Buat Data Master Kategori Penilaian
        $cat1 = EvaluationCategory::create([
            'nama_kategori' => 'Produktivitas Kerja',
            'deskripsi' => 'Kemampuan menyelesaikan target pekerjaan tepat waktu dengan hasil maksimal.'
        ]);

        $cat2 = EvaluationCategory::create([
            'nama_kategori' => 'Kedisiplinan Waktu',
            'deskripsi' => 'Kepatuhan terhadap jam masuk, jam istirahat, dan jam pulang perusahaan.'
        ]);

        $cat3 = EvaluationCategory::create([
            'nama_kategori' => 'Kualitas Hasil Kerja',
            'deskripsi' => 'Tingkat akurasi, minimnya revisi, dan kerapian dari tugas yang diberikan.'
        ]);

        // 3. Buat Data Absensi (Simulasi Hari Ini)
        $today = Carbon::today()->toDateString();
        
        Attendance::create([
            'employee_id' => $emp1->id,
            'tanggal' => $today,
            'waktu_masuk' => '07:45:00',
            'waktu_keluar' => '17:10:00',
            'status' => 'TEPAT WAKTU',
        ]);

        Attendance::create([
            'employee_id' => $emp2->id,
            'tanggal' => $today,
            'waktu_masuk' => '08:15:00',
            'waktu_keluar' => null, // Belum pulang
            'status' => 'TERLAMBAT',
        ]);

        // 4. Buat Data Rapor Evaluasi (Simulasi Bulan Ini)
        $bulanIni = now()->format('Y-m');

        EmployeeEvaluation::create([
            'employee_id' => $emp1->id,
            'evaluation_category_id' => $cat1->id,
            'skor' => 5,
            'keterangan' => 'Sangat cepat menyelesaikan modul aplikasi sesuai target sprint.',
            'periode' => $bulanIni,
        ]);

        EmployeeEvaluation::create([
            'employee_id' => $emp1->id,
            'evaluation_category_id' => $cat2->id,
            'skor' => 5,
            'keterangan' => 'Selalu datang lebih awal dan disiplin.',
            'periode' => $bulanIni,
        ]);

        EmployeeEvaluation::create([
            'employee_id' => $emp2->id,
            'evaluation_category_id' => $cat2->id,
            'skor' => 2,
            'keterangan' => 'Sering terlambat di minggu kedua bulan ini, perlu perbaikan.',
            'periode' => $bulanIni,
        ]);
        \App\Models\Setting::firstOrCreate(
    ['key' => 'jam_masuk_batas'],
    ['value' => '08:00', 'label' => 'Batas Jam Masuk (Tepat Waktu)']
);
\App\Models\Setting::firstOrCreate(
    ['key' => 'jam_masuk_mulai'],
    ['value' => '07:00', 'label' => 'Jam Mulai Absen Masuk']
);
\App\Models\Setting::firstOrCreate(
    ['key' => 'jam_pulang'],
    ['value' => '17:00', 'label' => 'Jam Pulang Normal']
);
    }
    
}