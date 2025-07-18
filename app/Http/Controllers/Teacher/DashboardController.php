<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Absence;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get classes taught by this teacher
        $myClasses = ClassModel::where('teacher_id', $user->id)
                              ->with(['students.absences'])
                              ->get();
        
        // Calculate statistics
        $totalStudents = $myClasses->sum(function($class) {
            return $class->students->count();
        });
        
        $todayAttendance = 0;
        $lateToday = 0;
        
        foreach ($myClasses as $class) {
            $todayAttendance += $class->students()
                ->whereHas('absences', function($query) {
                    $query->whereDate('created_at', today())
                          ->where('status', 'Hadir');
                })->count();
                
            $lateToday += $class->students()
                ->whereHas('absences', function($query) {
                    $query->whereDate('created_at', today())
                          ->where('status', 'Terlambat');
                })->count();
        }
        
        // Get recent absences
        $studentIds = $myClasses->pluck('students')->flatten()->pluck('id');
        $recentAbsences = Absence::whereIn('student_id', $studentIds)
                                ->with(['student.class'])
                                ->orderBy('created_at', 'desc')
                                ->limit(10)
                                ->get();
        
        // Chart data for last 7 days
        $chartDates = [];
        $chartAttendance = [];
        $chartLate = [];
        $chartAbsent = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->format('d/m');
            
            $attendance = Absence::whereIn('student_id', $studentIds)
                                ->whereDate('created_at', $date)
                                ->where('status', 'Hadir')
                                ->count();
            $chartAttendance[] = $attendance;
            
            $late = Absence::whereIn('student_id', $studentIds)
                          ->whereDate('created_at', $date)
                          ->where('status', 'Terlambat')
                          ->count();
            $chartLate[] = $late;
            
            $absent = Absence::whereIn('student_id', $studentIds)
                            ->whereDate('created_at', $date)
                            ->where('status', 'Alpha')
                            ->count();
            $chartAbsent[] = $absent;
        }
        
        return view('teacher.dashboard', compact(
            'myClasses',
            'totalStudents',
            'todayAttendance',
            'lateToday',
            'recentAbsences',
            'chartDates',
            'chartAttendance',
            'chartLate',
            'chartAbsent'
        ));
    }
    
    public function students(Request $request)
    {
        $user = auth()->user();
        $myClasses = ClassModel::where('teacher_id', $user->id)->get();
        
        $query = Student::whereIn('class_id', $myClasses->pluck('id'))
                       ->with(['class', 'absences']);
        
        // Filter by class if specified
        if ($request->class_id) {
            $query->where('class_id', $request->class_id);
        }
        
        // Search functionality
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%')
                  ->orWhere('student_id', 'like', '%' . $request->search . '%');
            });
        }
        
        $students = $query->orderBy('name')->paginate(15);
        
        return view('teacher.students', compact('students', 'myClasses'));
    }
    
    public function absences(Request $request)
    {
        $user = auth()->user();
        $myClasses = ClassModel::where('teacher_id', $user->id)->get();
        $studentIds = Student::whereIn('class_id', $myClasses->pluck('id'))->pluck('id');
        
        $query = Absence::whereIn('student_id', $studentIds)
                       ->with(['student.class']);
        
        // Filter by date
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }
        
        // Filter by class
        if ($request->class_id) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }
        
        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $absences = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Statistics
        $stats = [
            'total' => Absence::whereIn('student_id', $studentIds)->count(),
            'hadir' => Absence::whereIn('student_id', $studentIds)->where('status', 'Hadir')->count(),
            'terlambat' => Absence::whereIn('student_id', $studentIds)->where('status', 'Terlambat')->count(),
            'alpha' => Absence::whereIn('student_id', $studentIds)->where('status', 'Alpha')->count(),
        ];
        
        return view('teacher.absences', compact('absences', 'myClasses', 'stats'));
    }
    
    public function addNote(Request $request, Absence $absence)
    {
        // Check if this absence belongs to teacher's students
        $user = auth()->user();
        $myClasses = ClassModel::where('teacher_id', $user->id)->pluck('id');
        
        if (!$myClasses->contains($absence->student->class_id)) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'note' => 'required|string|max:500'
        ]);
        
        $absence->update([
            'note' => $request->note
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil ditambahkan'
        ]);
    }
}
