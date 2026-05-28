<?php
namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_dapat_dibuat()
    {
        Employee::create([
            'rfid_id'    => 'TEST001',
            'nama'       => 'Test Pegawai',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);

        $this->assertDatabaseHas('employees', [
            'rfid_id' => 'TEST001',
            'nama'    => 'Test Pegawai',
        ]);
    }

    public function test_rfid_id_harus_unik()
    {
        Employee::create([
            'rfid_id'    => 'SAMA001',
            'nama'       => 'Pegawai A',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        Employee::create([
            'rfid_id'    => 'SAMA001',
            'nama'       => 'Pegawai B',
            'nip'        => 'NIP-002',
            'departemen' => 'HR',
        ]);
    }

    public function test_employee_memiliki_relasi_attendance()
    {
        $emp = Employee::create([
            'rfid_id'    => 'EMP001',
            'nama'       => 'Test',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);

        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\HasMany::class,
            $emp->attendances()
        );
    }

    public function test_employee_memiliki_relasi_evaluasi()
    {
        $emp = Employee::create([
            'rfid_id'    => 'EMP002',
            'nama'       => 'Test',
            'nip'        => 'NIP-002',
            'departemen' => 'IT',
        ]);

        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\HasMany::class,
            $emp->evaluations()
        );
    }
}