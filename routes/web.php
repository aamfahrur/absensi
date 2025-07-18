<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AbsenceController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/scan');
});

// Halaman scan barcode untuk siswa (tanpa login)
Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
Route::post('/scan', [ScanController::class, 'store'])->name('scan.store');

// Dashboard dengan role-based redirect
Route::get('/dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->hasRole('guru')) {
        return redirect()->route('teacher.dashboard');
    }
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Student Management
    Route::resource('students', StudentController::class);
    Route::get('/students/{student}/barcode', [StudentController::class, 'generateBarcode'])->name('students.barcode');
    Route::get('/students/{student}/print-barcode', [StudentController::class, 'printBarcode'])->name('students.print-barcode');
    
    // Class Management
    Route::resource('classes', ClassController::class);
    Route::get('/classes/{class}/export-students', [ClassController::class, 'exportStudents'])->name('classes.export-students');
    Route::get('/classes/{class}/print-barcodes', [ClassController::class, 'printBarcodes'])->name('classes.print-barcodes');
    Route::get('/classes/export', [ClassController::class, 'export'])->name('classes.export');
    
    // Student Barcode and Movement
    Route::patch('/students/{student}/move', [StudentController::class, 'moveClass'])->name('students.move');
    Route::get('/students/bulk-barcode', [StudentController::class, 'bulkBarcode'])->name('students.bulk-barcode');
    Route::post('/students/bulk-barcode', [StudentController::class, 'generateBulkBarcode'])->name('students.generate-bulk-barcode');
    
    // User Management (Teachers)
    Route::resource('users', UserController::class);
    
    // Absence Management
    Route::resource('absences', AbsenceController::class);
    Route::get('/absences-export', [AbsenceController::class, 'export'])->name('absences.export');
    Route::get('/absences-report', [AbsenceController::class, 'report'])->name('absences.report');
});

// Teacher Routes
Route::middleware(['auth', 'role:guru'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');
    Route::get('/absences', [TeacherDashboardController::class, 'absences'])->name('absences');
    Route::post('/absences/{absence}/note', [TeacherDashboardController::class, 'addNote'])->name('absences.note');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
