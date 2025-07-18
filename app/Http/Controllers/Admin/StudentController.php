<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('class')
                          ->when(request('search'), function($query) {
                              $query->where('name', 'like', '%' . request('search') . '%')
                                    ->orWhere('nisn', 'like', '%' . request('search') . '%')
                                    ->orWhere('student_id', 'like', '%' . request('search') . '%');
                          })
                          ->when(request('class_id'), function($query) {
                              $query->where('class_id', request('class_id'));
                          })
                          ->orderBy('name')
                          ->paginate(15);
        
        $classes = ClassModel::where('is_active', true)->orderBy('name')->get();
        
        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = ClassModel::where('is_active', true)->orderBy('name')->get();
        return view('admin.students.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|unique:students,nisn',
            'student_id' => 'required|string|unique:students,student_id',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('storage/photos'), $photoName);
            $data['photo'] = 'photos/' . $photoName;
        }

        Student::create($data);

        return redirect()->route('admin.students.index')
                        ->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('class', 'absences');
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $classes = ClassModel::where('is_active', true)->orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nisn' => 'required|string|unique:students,nisn,' . $student->id,
            'student_id' => 'required|string|unique:students,student_id,' . $student->id,
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($student->photo && file_exists(public_path('storage/' . $student->photo))) {
                unlink(public_path('storage/' . $student->photo));
            }
            
            $photo = $request->file('photo');
            $photoName = time() . '_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('storage/photos'), $photoName);
            $data['photo'] = 'photos/' . $photoName;
        }

        $student->update($data);

        return redirect()->route('admin.students.index')
                        ->with('success', 'Data siswa berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Delete photo if exists
        if ($student->photo && file_exists(public_path('storage/' . $student->photo))) {
            unlink(public_path('storage/' . $student->photo));
        }
        
        $student->delete();

        return redirect()->route('admin.students.index')
                        ->with('success', 'Data siswa berhasil dihapus');
    }

    /**
     * Generate barcode for student
     */
    public function generateBarcode(Student $student)
    {
        $generator = new BarcodeGeneratorHTML();
        $barcode = $generator->getBarcode($student->barcode, $generator::TYPE_CODE_128);
        
        return response()->json([
            'barcode' => $barcode,
            'student' => $student
        ]);
    }

    /**
     * Print barcode card
     */
    public function printBarcode(Student $student)
    {
        $generator = new BarcodeGeneratorPNG();
        $barcode = base64_encode($generator->getBarcode($student->barcode, $generator::TYPE_CODE_128));
        
        $pdf = Pdf::loadView('admin.students.barcode-card', compact('student', 'barcode'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('kartu-barcode-' . $student->student_id . '.pdf');
    }

    /**
     * Move student to another class
     */
    public function moveClass(Request $request, Student $student)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id'
        ]);

        $oldClass = $student->class;
        $newClass = ClassModel::findOrFail($request->class_id);

        $student->update([
            'class_id' => $request->class_id
        ]);

        return redirect()->back()->with('success', 
            "Siswa {$student->name} berhasil dipindahkan dari {$oldClass->name} ke {$newClass->name}");
    }

    /**
     * Show bulk barcode generation form
     */
    public function bulkBarcode()
    {
        $classes = ClassModel::with('students')->where('is_active', true)->orderBy('name')->get();
        return view('admin.students.bulk-barcode', compact('classes'));
    }

    /**
     * Generate bulk barcode cards
     */
    public function generateBulkBarcode(Request $request)
    {
        $request->validate([
            'students' => 'required|array',
            'students.*' => 'exists:students,id',
            'card_size' => 'required|in:single,multiple'
        ]);

        $students = Student::whereIn('id', $request->students)->get();
        
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada siswa yang dipilih');
        }

        $pdf = Pdf::loadView('admin.students.barcode-card', compact('students'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('kartu-barcode-bulk-' . date('Y-m-d') . '.pdf');
    }
}
