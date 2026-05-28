<?php
namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KioskTest extends TestCase
{
    use RefreshDatabase;

    private function buatEmployee(string $rfid = 'RFID123'): Employee
    {
        return Employee::create([
            'rfid_id'    => $rfid,
            'nama'       => 'Test Pegawai',
            'nip'        => 'NIP-001',
            'departemen' => 'IT',
        ]);
    }

    private function buatSetting(): void
    {
        Setting::create(['key' => 'jam_masuk_batas', 'value' => '08:00']);
        Setting::create(['key' => 'jam_masuk_mulai', 'value' => '07:00']);
        Setting::create(['key' => 'jam_pulang',      'value' => '17:00']);
    }

    public function test_halaman_kiosk_dapat_diakses()
    {
        $response = $this->get(route('kiosk'));
        $response->assertStatus(200);
    }

    public function test_tap_rfid_tidak_dikenal_mengembalikan_error()
    {
        $this->buatSetting();

        $response = $this->postJson(route('kiosk.tap'), [
            'rfid_id' => 'TIDAK_ADA'
        ]);

        $response->assertStatus(404)
                 ->assertJson(['success' => false]);
    }

    public function test_tap_pertama_mencatat_absen_masuk()
    {
        $this->buatEmployee('RFID123');
        $this->buatSetting();

        $response = $this->postJson(route('kiosk.tap'), [
            'rfid_id' => 'RFID123'
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'type'    => 'masuk',
                 ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => Employee::where('rfid_id', 'RFID123')->first()->id,
        ]);
    }

    public function test_tap_kedua_mencatat_absen_pulang()
    {
        $emp = $this->buatEmployee('RFID123');
        $this->buatSetting();

        $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);
        $response = $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'type'    => 'keluar',
                 ]);

        $this->assertDatabaseMissing('attendances', [
            'employee_id'  => $emp->id,
            'waktu_keluar' => null,
        ]);
    }

    public function test_tap_ketiga_ditolak()
    {
        $this->buatEmployee('RFID123');
        $this->buatSetting();

        $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);
        $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);
        $response = $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);

        $response->assertStatus(400)
                 ->assertJson(['success' => false]);
    }

    public function test_status_tepat_waktu_jika_tap_sebelum_batas()
    {
        $this->buatEmployee('RFID123');
        Setting::create(['key' => 'jam_masuk_batas', 'value' => '23:59']);
        Setting::create(['key' => 'jam_masuk_mulai', 'value' => '00:00']);
        Setting::create(['key' => 'jam_pulang',      'value' => '17:00']);

        $response = $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);

        $response->assertJson([
            'success' => true,
            'data'    => ['status' => 'TEPAT WAKTU'],
        ]);
    }

    public function test_status_terlambat_jika_tap_setelah_batas()
    {
        $this->buatEmployee('RFID123');
        Setting::create(['key' => 'jam_masuk_batas', 'value' => '00:01']);
        Setting::create(['key' => 'jam_masuk_mulai', 'value' => '00:00']);
        Setting::create(['key' => 'jam_pulang',      'value' => '17:00']);

        $response = $this->postJson(route('kiosk.tap'), ['rfid_id' => 'RFID123']);

        $response->assertJson([
            'success' => true,
            'data'    => ['status' => 'TERLAMBAT'],
        ]);
    }
}