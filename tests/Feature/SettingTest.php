<?php
namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_dapat_disimpan_dan_diambil()
    {
        Setting::create(['key' => 'jam_masuk_batas', 'value' => '08:00']);

        $this->assertEquals('08:00', Setting::get('jam_masuk_batas'));
    }

    public function test_setting_mengembalikan_default_jika_tidak_ada()
    {
        $value = Setting::get('key_tidak_ada', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    public function test_setting_dapat_diupdate()
    {
        Setting::create(['key' => 'jam_masuk_batas', 'value' => '08:00']);

        Setting::updateOrCreate(
            ['key' => 'jam_masuk_batas'],
            ['value' => '09:00']
        );

        $this->assertEquals('09:00', Setting::get('jam_masuk_batas'));
    }
}