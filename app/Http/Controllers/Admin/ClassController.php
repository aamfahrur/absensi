<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use App\Models\Absence;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = ClassModel::with(['teacher', 'students']);

        // Apply filters
        if (request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        if (request('grade')) {
            $query->where('grade', request('grade'));
        }

        if (request('teacher_id')) {
            $query->where('teacher_id', request('teacher_id'));
        }

        $classes = $query->withCount('students')->orderBy('name')->paginate(10);
        
        // Get statistics
        $totalClasses = ClassModel::count();
        $totalStudents = Student::count();
        $totalTeachers = User::role('guru')->count();
        $avgStudentsPerClass = $totalClasses > 0 ? $totalStudents / $totalClasses : 0;
        
        // Get teachers for filter
        $teachers = User::role('guru')->orderBy('name')->get();

        return view('admin.classes.index', compact(
            'classes', 
            'totalClasses', 
            'totalStudents', 
            'totalTeachers', 
            'avgStudentsPerClass',
            'teachers'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = User::role('guru')->orderBy('name')->get();
        $totalClasses = ClassModel::count();
        $availableTeachers = User::role('guru')->whereDoesntHave('classes')->count();
        
        return view('admin.classes.create', compact('teachers', 'totalClasses', 'availableTeachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:classes',
            'grade' => 'required|string|max:2',
            'teacher_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'academic_year' => 'required|string|max:9',
            'max_capacity' => 'nullable|integer|min:1|max:50',
            'is_active' => 'boolean'
        ]);

        $class = ClassModel::create([
            'name' => $request->name,
            'grade' => $request->grade,
            'teacher_id' => $request->teacher_id,
            'description' => $request->description,
            'academic_year' => $request->academic_year,
            'max_capacity' => $request->max_capacity,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.classes.index')
                        ->with('success', 'Kelas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassModel $class)
    {
        $class->load(['teacher', 'students.absences']);
        
        // Get all classes for move student modal
        $allClasses = ClassModel::where('is_active', true)->orderBy('name')->get();
        
        // Calculate attendance statistics for this month
        $currentMonth = now()->format('Y-m');
        $attendanceStats = [
            'hadir' => Absence::whereHas('student', function($query) use ($class) {
                $query->where('class_id', $class->id);
            })->where('status', 'Hadir')
              ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$currentMonth])
              ->count(),
            
            'terlambat' => Absence::whereHas('student', function($query) use ($class) {
                $query->where('class_id', $class->id);
            })->where('status', 'Terlambat')
              ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$currentMonth])
              ->count(),
              
            'alpha' => Absence::whereHas('student', function($query) use ($class) {
                $query->where('class_id', $class->id);
            })->where('status', 'Alpha')
              ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$currentMonth])
              ->count()
        ];

        return view('admin.classes.show', compact('class', 'allClasses', 'attendanceStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassModel $class)
    {
        $teachers = User::role('guru')->orderBy('name')->get();
        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:classes,name,' . $class->id,
            'grade' => 'required|string|max:2',
            'teacher_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
            'academic_year' => 'required|string|max:9',
            'max_capacity' => 'nullable|integer|min:1|max:50',
            'is_active' => 'boolean'
        ]);

        $class->update([
            'name' => $request->name,
            'grade' => $request->grade,
            'teacher_id' => $request->teacher_id,
            'description' => $request->description,
            'academic_year' => $request->academic_year,
            'max_capacity' => $request->max_capacity,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.classes.show', $class)
                        ->with('success', 'Data kelas berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassModel $class)
    {
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->back()
                           ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa');
        }

        $class->delete();

        return redirect()->route('admin.classes.index')
                        ->with('success', 'Kelas berhasil dihapus');
    }

    /**
     * Export students in a class
     */
    public function exportStudents(ClassModel $class)
    {
        return Excel::download(new StudentsExport($class->id), 
                              'siswa-' . str_replace(' ', '-', strtolower($class->name)) . '.xlsx');
    }

    /**
     * Print barcode cards for all students in class
     */
    public function printBarcodes(ClassModel $class)
    {
        $students = $class->students()->where('is_active', true)->get();
        
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada siswa aktif di kelas ini');
        }

        $pdf = Pdf::loadView('admin.students.barcode-card', compact('students'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('kartu-barcode-' . str_replace(' ', '-', strtolower($class->name)) . '.pdf');
    }

    /**
     * Export all classes
     */
    public function export()
    {
        $classes = ClassModel::with(['teacher', 'students'])->get();
        
        return Excel::download(new ClassesExport, 'daftar-kelas.xlsx');
    }
}
