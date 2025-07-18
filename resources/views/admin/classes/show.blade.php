@extends('layouts.admin')

@section('title', 'Detail Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Detail Kelas: {{ $class->name }}</h1>
    <div>
        <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    {{-- Class Information --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Kelas</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama Kelas:</strong></td>
                        <td>{{ $class->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tingkat:</strong></td>
                        <td>
                            <span class="badge bg-secondary">Kelas {{ $class->grade }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tahun Ajaran:</strong></td>
                        <td>{{ $class->academic_year }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kapasitas:</strong></td>
                        <td>
                            {{ $class->students->count() }}{{ $class->max_capacity ? '/' . $class->max_capacity : '' }} siswa
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($class->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat:</strong></td>
                        <td>{{ $class->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
                
                @if($class->description)
                    <div class="mt-3">
                        <strong>Deskripsi:</strong>
                        <p class="text-muted mt-1">{{ $class->description }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Teacher Information --}}
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Wali Kelas</h5>
                @if(!$class->teacher)
                    <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus me-1"></i>Tambah
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($class->teacher)
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $class->teacher->name }}</h6>
                            <p class="text-muted mb-0">{{ $class->teacher->email }}</p>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-user-slash fa-2x mb-2"></i>
                        <p>Belum ada wali kelas</p>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Quick Stats --}}
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistik Absensi</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="border-end">
                            <div class="h5 text-success mb-0">{{ $attendanceStats['hadir'] ?? 0 }}</div>
                            <small class="text-muted">Hadir</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <div class="h5 text-warning mb-0">{{ $attendanceStats['terlambat'] ?? 0 }}</div>
                            <small class="text-muted">Terlambat</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="h5 text-danger mb-0">{{ $attendanceStats['alpha'] ?? 0 }}</div>
                        <small class="text-muted">Alpha</small>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <small class="text-muted">Data bulan ini</small>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Students List --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Daftar Siswa ({{ $class->students->count() }})</h5>
                    <small class="text-muted">Total siswa dalam kelas ini</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.students.create', ['class_id' => $class->id]) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-plus me-1"></i>Tambah Siswa
                    </a>
                    <button class="btn btn-outline-success btn-sm" onclick="exportStudents()">
                        <i class="fas fa-file-excel me-1"></i>Export
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="printBarcodes()">
                        <i class="fas fa-qrcode me-1"></i>Print Barcode
                    </button>
                </div>
            </div>
            <div class="card-body">
                {{-- Search --}}
                <div class="mb-3">
                    <input type="text" id="searchStudent" class="form-control" 
                           placeholder="Cari siswa berdasarkan nama, NISN, atau NIS...">
                </div>
                
                @if($class->students->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover" id="studentsTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">NISN</th>
                                    <th width="15%">NIS</th>
                                    <th width="25%">Nama Siswa</th>
                                    <th width="10%">JK</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($class->students as $index => $student)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-monospace">{{ $student->nisn }}</span>
                                    </td>
                                    <td>
                                        <span class="font-monospace">{{ $student->student_id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($student->photo)
                                                <img src="{{ asset('storage/' . $student->photo) }}" 
                                                     alt="{{ $student->name }}" 
                                                     class="rounded-circle me-2" 
                                                     style="width: 30px; height: 30px; object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px;">
                                                    <i class="fas fa-user text-white small"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $student->name }}</strong>
                                                <br><small class="text-muted">{{ $student->barcode }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $student->gender == 'L' ? 'bg-primary' : 'bg-pink' }}">
                                            {{ $student->gender == 'L' ? 'L' : 'P' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($student->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.students.show', $student) }}" 
                                               class="btn btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.students.edit', $student) }}" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary" 
                                                    onclick="moveStudent({{ $student->id }})" title="Pindah Kelas">
                                                <i class="fas fa-exchange-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada siswa di kelas ini</h6>
                        <p class="text-muted">Tambahkan siswa baru untuk kelas {{ $class->name }}</p>
                        <a href="{{ route('admin.students.create', ['class_id' => $class->id]) }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Tambah Siswa Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Move Student Modal --}}
<div class="modal fade" id="moveStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pindah Kelas Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="moveStudentForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pindah ke Kelas:</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Pilih Kelas Tujuan</option>
                            @foreach($allClasses as $otherClass)
                                @if($otherClass->id != $class->id)
                                    <option value="{{ $otherClass->id }}">
                                        {{ $otherClass->name }} ({{ $otherClass->students->count() }} siswa)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Siswa akan dipindahkan ke kelas yang dipilih dan riwayat absensi akan tetap tersimpan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Pindahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Search functionality
document.getElementById('searchStudent').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#studentsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Move student function
function moveStudent(studentId) {
    const modal = new bootstrap.Modal(document.getElementById('moveStudentModal'));
    const form = document.getElementById('moveStudentForm');
    form.action = `/admin/students/${studentId}/move`;
    modal.show();
}

// Export students
function exportStudents() {
    window.location.href = `/admin/classes/{{ $class->id }}/export-students`;
}

// Print barcodes
function printBarcodes() {
    window.open(`/admin/classes/{{ $class->id }}/print-barcodes`, '_blank');
}
</script>
@endsection

@section('styles')
<style>
.bg-pink {
    background-color: #e91e63 !important;
}
</style>
@endsection
