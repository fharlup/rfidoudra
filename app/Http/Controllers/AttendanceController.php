<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function kiosk()
    {
        return view('kiosk');
    }

    public function handleTap(Request $request)
    {
        $request->validate([
            'rfid_id' => 'required|string'
        ]);

        $rfid = $request->rfid_id;

        $employee = Employee::where('rfid_id', $rfid)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu RFID tidak terdaftar!'
            ], 404);
        }

        $today = Carbon::today()->toDateString();
        $now   = Carbon::now();

        // ── Ambil jam dari Setting (pakai default kalau belum diset) ──
        $jamBatas  = Setting::get('jam_masuk_batas', '08:00');  // batas tepat waktu
        $jamPulang = Setting::get('jam_pulang', '17:00');       // jam pulang normal

        $batasMasuk = Carbon::createFromFormat('H:i', $jamBatas);
        $statusMasuk = $now->lte($batasMasuk) ? 'TEPAT WAKTU' : 'TERLAMBAT';

        $attendance = Attendance::where('employee_id', $employee->id)
                                ->where('tanggal', $today)
                                ->first();

        // BELUM ABSEN SAMA SEKALI → ABSEN MASUK
        if (!$attendance) {
            Attendance::create([
                'employee_id' => $employee->id,
                'tanggal'     => $today,
                'waktu_masuk' => $now->toTimeString(),
                'status'      => $statusMasuk,
            ]);

            return response()->json([
                'success' => true,
                'type'    => 'masuk',
                'data'    => [
                    'nama'   => $employee->nama,
                    'nip'    => $employee->nip,
                    'waktu'  => $now->format('H:i:s'),
                    'status' => $statusMasuk,
                ]
            ]);
        }

        // SUDAH MASUK, BELUM KELUAR → ABSEN PULANG
        elseif (is_null($attendance->waktu_keluar)) {
            $attendance->update([
                'waktu_keluar' => $now->toTimeString()
            ]);

            return response()->json([
                'success' => true,
                'type'    => 'keluar',
                'data'    => [
                    'nama'   => $employee->nama,
                    'nip'    => $employee->nip,
                    'waktu'  => $now->format('H:i:s'),
                    'status' => 'PULANG',
                ]
            ]);
        }

        // SUDAH MASUK & KELUAR
        else {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen masuk dan pulang hari ini.'
            ], 400);
        }
    }
}