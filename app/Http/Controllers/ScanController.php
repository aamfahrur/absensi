<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Absence;
use Carbon\Carbon;

class ScanController extends Controller
{
    /**
     * Display the scan page
     */
    public function index()
    {
        return view('scan.index');
    }

    /**
     * Process barcode scan and record attendance
     */
    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        try {
            // Find student by barcode
            $student = Student::where('barcode', $request->barcode)
                             ->where('is_active', true)
                             ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode tidak ditemukan atau siswa tidak aktif!'
                ], 404);
            }

            // Check if student already attended today
            $today = Carbon::today();
            $existingAbsence = Absence::where('student_id', $student->id)
                                    ->whereDate('date', $today)
                                    ->first();

            if ($existingAbsence) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa sudah melakukan absensi hari ini pada jam ' . 
                               $existingAbsence->formatted_check_in_time
                ], 400);
            }

            // Get current time
            $now = Carbon::now();
            $checkInTime = $now->format('H:i:s');
            
            // Determine status based on time (after 07:15 is late)
            $lateTime = Carbon::parse('07:15:00');
            $status = $now->gt($lateTime) ? 'Terlambat' : 'Hadir';

            // Get device information
            $deviceInfo = [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => $now->toDateTimeString(),
            ];

            // Create absence record
            $absence = Absence::create([
                'student_id' => $student->id,
                'date' => $today,
                'check_in_time' => $checkInTime,
                'status' => $status,
                'device_info' => $deviceInfo,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil dicatat!',
                'data' => [
                    'student_name' => $student->name,
                    'student_id' => $student->student_id,
                    'class' => $student->class->name,
                    'check_in_time' => Carbon::parse($checkInTime)->format('H:i'),
                    'status' => $status,
                    'date' => $today->format('d/m/Y'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
