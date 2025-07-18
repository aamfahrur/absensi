<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\User;
use App\Models\Absence;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalStudents = Student::where('is_active', true)->count();
        $totalClasses = ClassModel::where('is_active', true)->count();
        $totalTeachers = User::role('guru')->where('is_active', true)->count();
        
        // Today's attendance
        $today = Carbon::today();
        $todayAttendance = Absence::whereDate('date', $today)->count();
        $todayPresent = Absence::whereDate('date', $today)->where('status', 'Hadir')->count();
        $todayLate = Absence::whereDate('date', $today)->where('status', 'Terlambat')->count();
        
        // Attendance percentage
        $attendancePercentage = $totalStudents > 0 ? round(($todayAttendance / $totalStudents) * 100, 1) : 0;
        
        // Recent absences (last 10)
        $recentAbsences = Absence::with(['student.class'])
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();
        
        // Weekly attendance chart data
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Absence::whereDate('date', $date)->count();
            $weeklyData[] = [
                'date' => $date->format('M d'),
                'count' => $count
            ];
        }
        
        // Class attendance summary
        $classAttendance = ClassModel::with(['students', 'students.absences' => function($query) use ($today) {
            $query->whereDate('date', $today);
        }])->where('is_active', true)->get()->map(function($class) {
            $totalStudents = $class->students->where('is_active', true)->count();
            $presentStudents = $class->students->filter(function($student) {
                return $student->absences->isNotEmpty();
            })->count();
            
            return [
                'class_name' => $class->name,
                'total_students' => $totalStudents,
                'present_students' => $presentStudents,
                'absent_students' => $totalStudents - $presentStudents,
                'percentage' => $totalStudents > 0 ? round(($presentStudents / $totalStudents) * 100, 1) : 0
            ];
        });

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalClasses', 
            'totalTeachers',
            'todayAttendance',
            'todayPresent',
            'todayLate',
            'attendancePercentage',
            'recentAbsences',
            'weeklyData',
            'classAttendance'
        ));
    }
}
