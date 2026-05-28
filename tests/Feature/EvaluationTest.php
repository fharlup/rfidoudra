<?php
namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeEvaluation;
use App\Models\EvaluationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_kategori_penilaian_dapat_dibuat()
    {
        EvaluationCategory::create([
            'nama_kategori' => 'Produktivitas',
            'deskripsi'     => 'Test deskripsi',
        ]);

        $this->assertDatabaseHas('evaluation_categories', [
            'nama_kategori' => 'Produktivitas',
        ]);
    }

    public function test_penilaian_pegawai_dapat_disimpan()
    {
        $emp = Employee::create([
            'rfid_id'    => 'EMP001',
            'nama'       => 'Test',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);

        $cat = EvaluationCategory::create([
            'nama_kategori' => 'Produktivitas',
            'deskripsi'     => 'Test',
        ]);

        EmployeeEvaluation::create([
            'employee_id'            => $emp->id,
            'evaluation_category_id' => $cat->id,
            'skor'                   => 5,
            'keterangan'             => 'Sangat baik',
            'periode'                => now()->format('Y-m'),
        ]);

        $this->assertDatabaseHas('employee_evaluations', [
            'employee_id' => $emp->id,
            'skor'        => 5,
        ]);
    }

    public function test_penilaian_memiliki_relasi_ke_employee_dan_kategori()
    {
        $emp = Employee::create([
            'rfid_id'    => 'EMP001',
            'nama'       => 'Test',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);

        $cat = EvaluationCategory::create([
            'nama_kategori' => 'Produktivitas',
            'deskripsi'     => 'Test',
        ]);

        $eval = EmployeeEvaluation::create([
            'employee_id'            => $emp->id,
            'evaluation_category_id' => $cat->id,
            'skor'                   => 4,
            'keterangan'             => 'Baik',
            'periode'                => now()->format('Y-m'),
        ]);

        $this->assertEquals('Test', $eval->employee->nama);
        $this->assertEquals('Produktivitas', $eval->evaluationCategory->nama_kategori);
    }
}