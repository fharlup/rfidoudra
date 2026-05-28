<?php
namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function buatEmployee(): Employee
    {
        return Employee::create([
            'rfid_id'    => 'EMP001',
            'nama'       => 'Test Pegawai',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);
    }

    public function test_attendance_dapat_dibuat()
    {
        $emp = $this->buatEmployee();

        Attendance::create([
            'employee_id' => $emp->id,
            'tanggal'     => now()->toDateString(),
            'waktu_masuk' => '08:00:00',
            'status'      => 'TEPAT WAKTU',
        ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $emp->id,
            'status'      => 'TEPAT WAKTU',
        ]);
    }

    public function test_attendance_memiliki_relasi_ke_employee()
    {
        $emp = $this->buatEmployee();

        $att = Attendance::create([
            'employee_id' => $emp->id,
            'tanggal'     => now()->toDateString(),
            'waktu_masuk' => '08:00:00',
            'status'      => 'TEPAT WAKTU',
        ]);

        $this->assertEquals($emp->id, $att->employee->id);
        $this->assertEquals('Test Pegawai', $att->employee->nama);
    }

    public function test_waktu_keluar_boleh_null()
    {
        $emp = $this->buatEmployee();

        $att = Attendance::create([
            'employee_id'  => $emp->id,
            'tanggal'      => now()->toDateString(),
            'waktu_masuk'  => '08:00:00',
            'waktu_keluar' => null,
            'status'       => 'TEPAT WAKTU',
        ]);

        $this->assertNull($att->waktu_keluar);
    }
}