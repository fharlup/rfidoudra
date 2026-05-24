<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Fungsi untuk menampilkan halaman UI Kiosk (Frontend nanti)
    public function kiosk()
    {
        return view('kiosk'); 
    }

    // Fungsi utama untuk memproses Tap RFID
    public function handleTap(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'rfid_id' => 'required|string'
        ]);

        $rfid = $request->rfid_id;

        // 2. Cari pegawai berdasarkan rfid_id
        $employee = Employee::where('rfid_id', $rfid)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu RFID tidak terdaftar!'
            ], 404);
        }

        // 3. Siapkan waktu saat ini
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->toTimeString();
        
        // Aturan jam masuk (Misal batas telat adalah jam 08:00 pagi)
        $batasMasuk = '08:00:00';
        $statusMasuk = ($now > $batasMasuk) ? 'TERLAMBAT' : 'TEPAT WAKTU';

        // 4. Cek apakah hari ini pegawai tersebut sudah absen
        $attendance = Attendance::where('employee_id', $employee->id)
                                ->where('tanggal', $today)
                                ->first();

        // JIKA BELUM ABSEN SAMA SEKALI -> ABSEN MASUK
        if (!$attendance) {
            Attendance::create([
                'employee_id' => $employee->id,
                'tanggal' => $today,
                'waktu_masuk' => $now,
                'status' => $statusMasuk,
            ]);

            return response()->json([
                'success' => true,
                'type' => 'masuk',
                'data' => [
                    'nama' => $employee->nama,
                    'nip' => $employee->nip,
                    'waktu' => $now,
                    'status' => $statusMasuk
                ]
            ]);
        } 
        
        // JIKA SUDAH ABSEN MASUK TAPI BELUM ABSEN KELUAR -> ABSEN KELUAR
        elseif (is_null($attendance->waktu_keluar)) {
            $attendance->update([
                'waktu_keluar' => $now
            ]);

            return response()->json([
                'success' => true,
                'type' => 'keluar',
                'data' => [
                    'nama' => $employee->nama,
                    'nip' => $employee->nip,
                    'waktu' => $now,
                    'status' => 'PULANG' // Hanya label untuk ditampilkan di layar
                ]
            ]);
        } 
        
        // JIKA SUDAH ABSEN MASUK & KELUAR
        else {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen masuk dan pulang hari ini.'
            ], 400);
        }
    }
}